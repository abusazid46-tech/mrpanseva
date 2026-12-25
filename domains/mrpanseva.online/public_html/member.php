<?php
require_once __DIR__ . '/includes/store.php';

$auth = $_SESSION['auth_user'] ?? null;
if (!$auth) {
    header('Location: login.php');
    exit;
}
if (($auth['role'] ?? '') === 'admin') {
    header('Location: admin.php');
    exit;
}

$db = load_db();
$userIndex = null;
foreach ($db['users'] as $i => $u) {
    if ($u['username'] === $auth['username']) {
        $userIndex = $i;
        break;
    }
}
if ($userIndex === null) {
    header('Location: logout.php');
    exit;
}

$notice = '';
// Handle payment / plan activation (supports Razorpay payment_id or direct/trial activation)
if (isset($_POST['activate_plan'])) {
    $planKey = $_POST['plan_name'] ?? '';
    $rzpPaymentId = trim($_POST['razorpay_payment_id'] ?? '');

    if (isset($db['plans'][$planKey])) {
        $plan = $db['plans'][$planKey];
        $days = (int)$plan['days'];
        $amount = (int)$plan['amount'];

        $baseTime = is_user_sub_active($db['users'][$userIndex])
            ? strtotime($db['users'][$userIndex]['expires_at'])
            : time();

        $newExpiry = date('Y-m-d', $baseTime + ($days * 86400));
        $db['users'][$userIndex]['plan'] = $planKey;
        $db['users'][$userIndex]['expires_at'] = $newExpiry;
        $db['users'][$userIndex]['status'] = 'active';

        $db['payments'][] = [
            'id'         => 'PAY_' . strtoupper(bin2hex(random_bytes(4))),
            'username'   => $db['users'][$userIndex]['username'],
            'plan'       => $planKey,
            'amount'     => $amount,
            'rzp_pay_id' => $rzpPaymentId !== '' ? $rzpPaymentId : ($amount === 0 ? 'FREE_TRIAL' : 'RZP_SIM_' . rand(10000, 99999)),
            'created_at' => date('Y-m-d H:i:s')
        ];

        save_db($db);
        $notice = '<div class="alert-ok">Plan <strong>' . htmlspecialchars($planKey) . '</strong> activate ho gaya! Validity: <strong>' . htmlspecialchars($newExpiry) . '</strong></div>';
    }
}

$user = $db['users'][$userIndex];
$subActive = is_user_sub_active($user);
$plans = $db['plans'];
$rzp = $db['razorpay'];
$company = $db['company'];
$portals = $db['portals'];
$sections = get_service_sections();
$myPayments = array_values(array_filter($db['payments'], fn($p) => $p['username'] === $user['username']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($company['name']) ?> — Member Panel</title>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
body { background: #f1f5f9; color: #0f172a; min-height: 100vh; }

.layout { display: flex; min-height: 100vh; }

/* Left Sidebar */
.sidebar {
  width: 255px;
  background: #0f172a;
  color: #e2e8f0;
  padding: 20px 14px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  flex-shrink: 0;
}
.side-brand { display: flex; align-items: center; gap: 10px; padding: 6px 8px 18px; border-bottom: 1px solid #1e293b; margin-bottom: 14px; }
.side-logo { background: linear-gradient(135deg, #ec4899, #2563eb); padding: 8px 11px; border-radius: 10px; font-weight: 800; color: #fff; }
.side-nav { display: flex; flex-direction: column; gap: 6px; }
.nav-item {
  width: 100%;
  text-align: left;
  background: transparent;
  color: #cbd5e1;
  border: none;
  padding: 11px 13px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 10px;
}
.nav-item:hover, .nav-item.active { background: #1e293b; color: #fff; }
.nav-item.logout { color: #fca5a5; margin-top: 10px; }

/* Main Content */
.main { flex: 1; padding: 22px; overflow-x: hidden; }
.topbar {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 14px 18px;
  margin-bottom: 18px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
}
.badge-active { background: #dcfce7; color: #166534; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
.badge-exp { background: #fee2e2; color: #991b1b; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }

.alert-ok {
  background: #dcfce7;
  border: 1px solid #86efac;
  color: #14532d;
  padding: 12px 16px;
  border-radius: 12px;
  margin-bottom: 16px;
  font-size: 14px;
}

.section-view { display: none; }
.section-view.active { display: block; }

.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 20px; }
.stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; }
.stat span { font-size: 12px; color: #64748b; display: block; margin-bottom: 4px; }
.stat strong { font-size: 19px; }

.plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
.plan-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.plan-price { font-size: 28px; font-weight: 800; color: #2563eb; margin: 10px 0 6px; }
.plan-meta { font-size: 13px; color: #475569; margin-bottom: 12px; line-height: 1.5; }
.btn-pay {
  width: 100%;
  padding: 11px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(90deg, #2563eb, #7c3aed);
  color: #fff;
  font-weight: 700;
  cursor: pointer;
}

.card-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; margin-bottom: 18px; }
table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
th { background: #f8fafc; }

.tools-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 12px; }
.tool-tile { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 10px; text-align: center; }

@media (max-width: 820px) {
  .layout { flex-direction: column; }
  .sidebar { width: 100%; }
}
</style>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div>
      <div class="side-brand">
        <div class="side-logo">MP</div>
        <div>
          <strong><?= htmlspecialchars($company['name']) ?></strong>
          <div style="font-size:11.5px;color:#94a3b8;">Member Sidebar</div>
        </div>
      </div>

      <div class="side-nav">
        <button type="button" class="nav-item active" data-view="view-overview">📊 Overview</button>
        <button type="button" class="nav-item" data-view="view-plans">💳 Subscription & Razorpay</button>
        <button type="button" class="nav-item" data-view="view-tools">⚡ Cyber Cafe Tools</button>
        <button type="button" class="nav-item" data-view="view-payments">🧾 Payment History</button>
        <a href="index.php" class="nav-item">🌐 Public Home</a>
        <a href="logout.php" class="nav-item logout">⏻ Logout</a>
      </div>
    </div>

    <div style="font-size:12px;color:#94a3b8;padding:10px 8px;border-top:1px solid #1e293b;">
      User: <strong style="color:#fff;"><?= htmlspecialchars($user['username']) ?></strong><br>
      Plan: <strong style="color:#93c5fd;"><?= htmlspecialchars($user['plan']) ?></strong>
    </div>
  </aside>

  <main class="main">
    <div class="topbar">
      <div>
        <strong>Welcome, <?= htmlspecialchars($user['name']) ?></strong>
        <div style="font-size:12.5px;color:#64748b;">Username: <?= htmlspecialchars($user['username']) ?> • Valid till: <?= htmlspecialchars($user['expires_at']) ?></div>
      </div>
      <div>
        <?php if ($subActive): ?>
          <span class="badge-active">Subscription Active</span>
        <?php else: ?>
          <span class="badge-exp">Subscription Expired</span>
        <?php endif; ?>
      </div>
    </div>

    <?= $notice ?>

    <!-- OVERVIEW -->
    <section class="section-view active" id="view-overview">
      <div class="stats">
        <div class="stat"><span>Current Plan</span><strong><?= htmlspecialchars($user['plan']) ?></strong></div>
        <div class="stat"><span>Expiry Date</span><strong><?= htmlspecialchars($user['expires_at']) ?></strong></div>
        <div class="stat"><span>Razorpay Gateway</span><strong><?= $rzp['enabled'] ? strtoupper($rzp['mode']) . ' Ready' : 'Disabled' ?></strong></div>
        <div class="stat"><span>Total Payments</span><strong><?= count($myPayments) ?></strong></div>
      </div>

      <div class="card-box">
        <h3 style="margin-bottom:10px;">Quick Portals</h3>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <a href="<?= htmlspecialchars($portals['pan']) ?>" target="_blank" class="btn-pay" style="width:auto;padding:9px 16px;text-decoration:none;">PAN Portal ↗</a>
          <a href="<?= htmlspecialchars($portals['print']) ?>" target="_blank" class="btn-pay" style="width:auto;padding:9px 16px;text-decoration:none;">Print Portal ↗</a>
          <a href="<?= htmlspecialchars($portals['printout']) ?>" target="_blank" class="btn-pay" style="width:auto;padding:9px 16px;text-decoration:none;">Print Out ↗</a>
        </div>
      </div>
    </section>

    <!-- PLANS & RAZORPAY -->
    <section class="section-view" id="view-plans">
      <div class="plans-grid">
        <?php foreach ($plans as $key => $pl): ?>
          <div class="plan-card">
            <div>
              <h3><?= htmlspecialchars($pl['name']) ?> Plan</h3>
              <div class="plan-price">₹<?= (int)$pl['amount'] ?></div>
              <div class="plan-meta">
                Validity: <strong><?= (int)$pl['days'] ?> Days</strong><br>
                Limit: <strong><?= (int)$pl['doc_limit'] ?> Docs</strong><br>
                <?= htmlspecialchars($pl['desc']) ?>
              </div>
            </div>

            <form method="post" class="pay-form">
              <input type="hidden" name="activate_plan" value="1">
              <input type="hidden" name="plan_name" value="<?= htmlspecialchars($key) ?>">
              <input type="hidden" name="razorpay_payment_id" class="rzp-pay-id" value="">
              <button type="button" class="btn-pay"
                onclick="startPlanCheckout(this.form, <?= json_encode($key) ?>, <?= (int)$pl['amount'] ?>)">
                <?= (int)$pl['amount'] === 0 ? 'Activate Free Trial' : 'Pay ₹' . (int)$pl['amount'] . ' via Razorpay' ?>
              </button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- TOOLS -->
    <section class="section-view" id="view-tools">
      <?php foreach ($sections as $sec): ?>
        <div class="card-box">
          <h3 style="margin-bottom:12px;"><?= htmlspecialchars($sec['title']) ?></h3>
          <div class="tools-grid">
            <?php foreach ($sec['items'] as $it): ?>
              <div class="tool-tile">
                <div style="font-size:22px;margin-bottom:6px;"><?= $it['icon'] ?></div>
                <strong style="font-size:13px;display:block;"><?= htmlspecialchars($it['title']) ?></strong>
                <span style="font-size:11px;color:#64748b;"><?= htmlspecialchars($it['sub']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </section>

    <!-- PAYMENTS -->
    <section class="section-view" id="view-payments">
      <div class="card-box">
        <h3 style="margin-bottom:12px;">Your Payment History</h3>
        <table>
          <thead>
            <tr><th>Payment ID</th><th>Plan</th><th>Amount</th><th>Razorpay Ref</th><th>Date</th></tr>
          </thead>
          <tbody>
            <?php if (!$myPayments): ?>
              <tr><td colspan="5" style="text-align:center;color:#64748b;">Abhi tak koi payment record nahi hai.</td></tr>
            <?php else: foreach ($myPayments as $pay): ?>
              <tr>
                <td><?= htmlspecialchars($pay['id']) ?></td>
                <td><?= htmlspecialchars($pay['plan']) ?></td>
                <td>₹<?= (int)$pay['amount'] ?></td>
                <td><?= htmlspecialchars($pay['rzp_pay_id']) ?></td>
                <td><?= htmlspecialchars($pay['created_at']) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

<script>
const RZP_CONFIG = <?= json_encode($rzp) ?>;
const USER_INFO  = <?= json_encode(['name' => $user['name'], 'phone' => $user['phone']]) ?>;
const SITE_NAME  = <?= json_encode($company['name']) ?>;

document.querySelectorAll('.nav-item[data-view]').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.nav-item[data-view]').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.section-view').forEach(s => s.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(btn.dataset.view).classList.add('active');
  });
});

function startPlanCheckout(form, planName, amount) {
  const payIdInput = form.querySelector('.rzp-pay-id');
  if (amount <= 0) {
    payIdInput.value = 'TRIAL_' + Date.now();
    form.submit();
    return;
  }

  if (!RZP_CONFIG.enabled || !RZP_CONFIG.key_id || RZP_CONFIG.key_id.includes('YourKeyIdHere')) {
    if (confirm(`Razorpay Key abhi test/placeholder mode mein hai. Kya aap ₹${amount} (${planName}) ka demo payment complete karna chahte hain?`)) {
      payIdInput.value = 'pay_demo_' + Date.now();
      form.submit();
    }
    return;
  }

  const options = {
    key: RZP_CONFIG.key_id,
    amount: amount * 100,
    currency: RZP_CONFIG.currency || 'INR',
    name: SITE_NAME,
    description: planName + ' Subscription',
    prefill: { name: USER_INFO.name, contact: USER_INFO.phone },
    handler: function (response) {
      payIdInput.value = response.razorpay_payment_id || ('pay_' + Date.now());
      form.submit();
    }
  };
  const rzp = new Razorpay(options);
  rzp.open();
}
</script>
</body>
</html>