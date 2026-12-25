<?php
require_once __DIR__ . '/includes/store.php';

$auth = $_SESSION['auth_user'] ?? null;
if (!$auth || ($auth['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$db = load_db();
$msg = '';

// 1. Add User
if (isset($_POST['add_user'])) {
    $name     = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    $role     = ($_POST['role'] ?? 'member') === 'admin' ? 'admin' : 'member';
    $plan     = $_POST['plan'] ?? 'Trial';

    if ($name !== '' && $username !== '' && $password !== '') {
        if (find_user_by_username($db, $username)) {
            $msg = '<div class="alert-err">Username pehle se maujood hai!</div>';
        } else {
            $days = (int)($db['plans'][$plan]['days'] ?? 7);
            $maxId = 0;
            foreach ($db['users'] as $u) { if ($u['id'] > $maxId) $maxId = $u['id']; }

            $db['users'][] = [
                'id'         => $maxId + 1,
                'name'       => $name,
                'username'   => $username,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'role'       => $role,
                'phone'      => $phone,
                'plan'       => $plan,
                'expires_at' => date('Y-m-d', time() + ($days * 86400)),
                'status'     => 'active'
            ];
            save_db($db);
            $msg = '<div class="alert-ok">Naya user <strong>' . htmlspecialchars($username) . '</strong> add ho gaya!</div>';
        }
    }
}

// 2. Remove / Delete User
if (isset($_POST['delete_user_id'])) {
    $delId = (int)$_POST['delete_user_id'];
    $db['users'] = array_values(array_filter($db['users'], function ($u) use ($delId, $auth) {
        if ((int)$u['id'] === $delId && $u['username'] === $auth['username']) {
            return true; // Khud ka active admin account accidental delete se bachayein
        }
        return (int)$u['id'] !== $delId;
    }));
    save_db($db);
    $msg = '<div class="alert-ok">User remove kar diya gaya!</div>';
}

// 3. Assign / Update User Subscription
if (isset($_POST['update_user_sub'])) {
    $uid  = (int)$_POST['user_id'];
    $plan = $_POST['user_plan'] ?? 'Trial';
    $days = max(1, (int)($_POST['extra_days'] ?? ($db['plans'][$plan]['days'] ?? 30)));

    foreach ($db['users'] as &$u) {
        if ((int)$u['id'] === $uid) {
            $u['plan'] = $plan;
            $u['expires_at'] = date('Y-m-d', time() + ($days * 86400));
            $u['status'] = 'active';
            break;
        }
    }
    unset($u);
    save_db($db);
    $msg = '<div class="alert-ok">User subscription update ho gaya!</div>';
}

// 4. Save 4 Subscription Plans & Amounts (Trial, Starter, Business, Enterprise)
if (isset($_POST['save_plans'])) {
    foreach (['Trial', 'Starter', 'Business', 'Enterprise'] as $pName) {
        $amt   = max(0, (int)($_POST['plan_amount'][$pName] ?? 0));
        $days  = max(1, (int)($_POST['plan_days'][$pName] ?? 7));
        $limit = max(1, (int)($_POST['plan_limit'][$pName] ?? 10));
        $desc  = trim($_POST['plan_desc'][$pName] ?? ($db['plans'][$pName]['desc'] ?? ''));

        $db['plans'][$pName] = [
            'name'      => $pName,
            'amount'    => $amt,
            'days'      => $days,
            'doc_limit' => $limit,
            'desc'      => $desc
        ];
    }
    save_db($db);
    $msg = '<div class="alert-ok">Sabhi 4 plans (Trial, Starter, Business, Enterprise) aur unke amounts save ho gaye!</div>';
}

// 5. Save Razorpay Settings
if (isset($_POST['save_razorpay'])) {
    $db['razorpay'] = [
        'enabled'    => isset($_POST['rzp_enabled']),
        'mode'       => ($_POST['rzp_mode'] ?? 'test') === 'live' ? 'live' : 'test',
        'key_id'     => trim($_POST['rzp_key_id'] ?? ''),
        'key_secret' => trim($_POST['rzp_key_secret'] ?? ''),
        'currency'   => 'INR'
    ];
    save_db($db);
    $msg = '<div class="alert-ok">Razorpay payment gateway settings save ho gayi!</div>';
}

// 6. Save Portals & Company Footer Info
if (isset($_POST['save_company_portals'])) {
    $db['portals'] = [
        'pan'      => trim($_POST['p_pan'] ?? 'https://mrpanseva.com'),
        'print'    => trim($_POST['p_print'] ?? 'https://mrpanseva.shop'),
        'printout' => trim($_POST['p_printout'] ?? 'https://mrpanseva.online')
    ];
    $db['company'] = [
        'name'      => trim($_POST['c_name'] ?? 'Mrpanseva'),
        'tagline'   => trim($_POST['c_tagline'] ?? 'Digital Print & Cyber Cafe'),
        'copyright' => trim($_POST['c_copyright'] ?? '© 2026 Mrpanseva — All Rights Reserved.'),
        'phone'     => trim($_POST['c_phone'] ?? ''),
        'email'     => trim($_POST['c_email'] ?? ''),
        'address'   => trim($_POST['c_address'] ?? ''),
        'whatsapp'  => preg_replace('/[^0-9]/', '', $_POST['c_whatsapp'] ?? ''),
        'youtube'   => trim($_POST['c_youtube'] ?? '#'),
        'telegram'  => trim($_POST['c_telegram'] ?? '#')
    ];
    save_db($db);
    $msg = '<div class="alert-ok">Portals aur Company Footer details save ho gayi!</div>';
}

$plans = $db['plans'];
$rzp = $db['razorpay'];
$company = $db['company'];
$portals = $db['portals'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($company['name']) ?> — Admin Panel</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
body { background: #f1f5f9; color: #0f172a; min-height: 100vh; }

.topbar {
  background: #0f172a;
  color: #fff;
  padding: 14px 4%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  position: sticky;
  top: 0;
  z-index: 100;
}
.btn {
  border: none;
  border-radius: 8px;
  padding: 8px 14px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
}
.btn-primary { background: #2563eb; color: #fff; }
.btn-success { background: #16a34a; color: #fff; }
.btn-danger { background: #ef4444; color: #fff; }
.btn-light { background: #334155; color: #fff; }
.btn-sm { padding: 6px 10px; font-size: 12px; }

.wrap { max-width: 1240px; margin: 22px auto; padding: 0 16px 50px; }

.alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #14532d; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; }
.alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; }

.card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; margin-bottom: 20px; }
.card h2 { font-size: 17px; margin-bottom: 14px; padding-left: 10px; border-left: 4px solid #2563eb; }

.grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px; }
.grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px; }

label { display: block; font-size: 12.5px; font-weight: 600; color: #334155; margin-bottom: 5px; }
input, select {
  width: 100%;
  padding: 9px 11px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 13.5px;
  background: #fff;
}

.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
th { background: #f8fafc; }

.contact-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
</style>
</head>
<body>
<header class="topbar">
  <div>
    <strong><?= htmlspecialchars($company['name']) ?> — Admin Control Panel</strong>
    <div style="font-size:12px;color:#94a3b8;">Admin: <?= htmlspecialchars($auth['username']) ?></div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="index.php" class="btn btn-light">🌐 Public Portal</a>
    <a href="logout.php" class="btn btn-danger">⏻ Logout</a>
  </div>
</header>

<main class="wrap">
  <?= $msg ?>

  <!-- 1. 4 SUBSCRIPTION PLANS & AMOUNT SETUP -->
  <section class="card">
    <h2>1. Subscription Plans & Amount Setup (Trial, Starter, Business, Enterprise)</h2>
    <form method="post">
      <div class="grid-4">
        <?php foreach (['Trial', 'Starter', 'Business', 'Enterprise'] as $pKey):
          $p = $plans[$pKey]; ?>
          <div style="border:1px solid #e2e8f0;border-radius:12px;padding:14px;background:#f8fafc;">
            <strong style="font-size:15px;display:block;margin-bottom:10px;"><?= htmlspecialchars($pKey) ?></strong>

            <label>Amount (₹)</label>
            <input type="number" name="plan_amount[<?= $pKey ?>]" value="<?= (int)$p['amount'] ?>" min="0" required style="margin-bottom:8px;">

            <label>Validity (Days)</label>
            <input type="number" name="plan_days[<?= $pKey ?>]" value="<?= (int)$p['days'] ?>" min="1" required style="margin-bottom:8px;">

            <label>Document Limit</label>
            <input type="number" name="plan_limit[<?= $pKey ?>]" value="<?= (int)$p['doc_limit'] ?>" min="1" required style="margin-bottom:8px;">

            <label>Short Description</label>
            <input type="text" name="plan_desc[<?= $pKey ?>]" value="<?= htmlspecialchars($p['desc']) ?>">
          </div>
        <?php endforeach; ?>
      </div>
      <button type="submit" name="save_plans" class="btn btn-success">💾 Save All 4 Plans</button>
    </form>
  </section>

  <!-- 2. RAZORPAY PAYMENT GATEWAY SETUP -->
  <section class="card">
    <h2>2. Razorpay Payment Gateway Configuration</h2>
    <form method="post">
      <div class="grid-3">
        <div>
          <label>Mode</label>
          <select name="rzp_mode">
            <option value="test" <?= $rzp['mode'] === 'test' ? 'selected' : '' ?>>Test Mode</option>
            <option value="live" <?= $rzp['mode'] === 'live' ? 'selected' : '' ?>>Live Mode</option>
          </select>
        </div>
        <div>
          <label>Razorpay Key ID</label>
          <input type="text" name="rzp_key_id" value="<?= htmlspecialchars($rzp['key_id']) ?>" placeholder="rzp_test_... / rzp_live_...">
        </div>
        <div>
          <label>Razorpay Key Secret</label>
          <input type="text" name="rzp_key_secret" value="<?= htmlspecialchars($rzp['key_secret']) ?>" placeholder="Enter Key Secret">
        </div>
      </div>
      <label style="display:inline-flex;align-items:center;gap:8px;margin-bottom:14px;">
        <input type="checkbox" name="rzp_enabled" <?= !empty($rzp['enabled']) ? 'checked' : '' ?> style="width:auto;">
        Enable Razorpay Payment Gateway on Member Panel
      </label><br>
      <button type="submit" name="save_razorpay" class="btn btn-primary">💳 Save Razorpay Settings</button>
    </form>
  </section>

  <!-- 3. ADD USER & MANAGE USERS -->
  <section class="card">
    <h2>3. Add User & Manage Subscriptions</h2>
    <form method="post" style="margin-bottom:20px;">
      <div class="grid-4">
        <div>
          <label>Full Name / Shop Name *</label>
          <input type="text" name="name" required placeholder="e.g. Assam Cyber Cafe">
        </div>
        <div>
          <label>Username *</label>
          <input type="text" name="username" required placeholder="e.g. assam_cafe">
        </div>
        <div>
          <label>Password *</label>
          <input type="password" name="password" required placeholder="Set password">
        </div>
        <div>
          <label>Phone</label>
          <input type="text" name="phone" placeholder="+91...">
        </div>
        <div>
          <label>Role</label>
          <select name="role">
            <option value="member">Member</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div>
          <label>Initial Plan</label>
          <select name="plan">
            <?php foreach (array_keys($plans) as $pk): ?>
              <option value="<?= htmlspecialchars($pk) ?>"><?= htmlspecialchars($pk) ?> (₹<?= (int)$plans[$pk]['amount'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <button type="submit" name="add_user" class="btn btn-success">➕ Add User</button>
    </form>

    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Username</th><th>Role</th><th>Plan</th><th>Expires</th><th>Assign Plan</th><th>Delete</th></tr>
        </thead>
        <tbody>
          <?php foreach ($db['users'] as $u): ?>
            <tr>
              <td><?= (int)$u['id'] ?></td>
              <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
              <td><?= htmlspecialchars($u['username']) ?></td>
              <td><?= htmlspecialchars($u['role']) ?></td>
              <td><?= htmlspecialchars($u['plan']) ?></td>
              <td><?= htmlspecialchars($u['expires_at']) ?></td>
              <td>
                <form method="post" style="display:flex;gap:6px;align-items:center;">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <select name="user_plan" style="width:auto;padding:5px 8px;">
                    <?php foreach (array_keys($plans) as $pk): ?>
                      <option value="<?= htmlspecialchars($pk) ?>" <?= $u['plan'] === $pk ? 'selected' : '' ?>><?= htmlspecialchars($pk) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <input type="number" name="extra_days" value="30" min="1" style="width:70px;padding:5px 8px;">
                  <button type="submit" name="update_user_sub" class="btn btn-primary btn-sm">Update</button>
                </form>
              </td>
              <td>
                <?php if ($u['username'] !== $auth['username']): ?>
                  <form method="post" onsubmit="return confirm('User remove karein?');">
                    <input type="hidden" name="delete_user_id" value="<?= (int)$u['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                  </form>
                <?php else: ?>
                  <span style="font-size:12px;color:#64748b;">Current</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- 4. PORTALS & FOOTER COMPANY DETAILS + CONTACT -->
  <section class="card">
    <h2>4. Portal Links & Footer Company Details</h2>
    <form method="post">
      <div class="grid-3">
        <div>
          <label>PAN Portal URL</label>
          <input type="url" name="p_pan" value="<?= htmlspecialchars($portals['pan']) ?>">
        </div>
        <div>
          <label>Print Portal URL</label>
          <input type="url" name="p_print" value="<?= htmlspecialchars($portals['print']) ?>">
        </div>
        <div>
          <label>Print Out Portal URL</label>
          <input type="url" name="p_printout" value="<?= htmlspecialchars($portals['printout']) ?>">
        </div>
      </div>

      <div class="grid-3">
        <div>
          <label>Company Name</label>
          <input type="text" name="c_name" value="<?= htmlspecialchars($company['name']) ?>">
        </div>
        <div>
          <label>Tagline</label>
          <input type="text" name="c_tagline" value="<?= htmlspecialchars($company['tagline']) ?>">
        </div>
        <div>
          <label>Copyright Text</label>
          <input type="text" name="c_copyright" value="<?= htmlspecialchars($company['copyright']) ?>">
        </div>
        <div>
          <label>Contact Phone</label>
          <input type="text" name="c_phone" value="<?= htmlspecialchars($company['phone']) ?>">
        </div>
        <div>
          <label>WhatsApp Number (digits only)</label>
          <input type="text" name="c_whatsapp" value="<?= htmlspecialchars($company['whatsapp']) ?>">
        </div>
        <div>
          <label>Support Email</label>
          <input type="email" name="c_email" value="<?= htmlspecialchars($company['email']) ?>">
        </div>
        <div>
          <label>Address</label>
          <input type="text" name="c_address" value="<?= htmlspecialchars($company['address']) ?>">
        </div>
        <div>
          <label>YouTube URL</label>
          <input type="text" name="c_youtube" value="<?= htmlspecialchars($company['youtube']) ?>">
        </div>
        <div>
          <label>Telegram URL</label>
          <input type="text" name="c_telegram" value="<?= htmlspecialchars($company['telegram']) ?>">
        </div>
      </div>

      <button type="submit" name="save_company_portals" class="btn btn-success">💾 Save Portals & Company Details</button>
    </form>

    <div class="contact-actions">
      <?php if (!empty($company['whatsapp'])): ?>
        <a href="https://api.whatsapp.com/send/?phone=<?= urlencode($company['whatsapp']) ?>" target="_blank" class="btn btn-success btn-sm">💬 WhatsApp Contact</a>
      <?php endif; ?>
      <?php if (!empty($company['phone'])): ?>
        <a href="tel:<?= urlencode($company['phone']) ?>" class="btn btn-primary btn-sm">📞 Call Support</a>
      <?php endif; ?>
      <?php if (!empty($company['email'])): ?>
        <a href="mailto:<?= urlencode($company['email']) ?>" class="btn btn-light btn-sm">✉️ Email Support</a>
      <?php endif; ?>
    </div>
  </section>
</main>
</body>
</html>