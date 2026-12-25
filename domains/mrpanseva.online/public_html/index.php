<?php
require_once __DIR__ . '/includes/store.php';
$db = load_db();
$sections = get_service_sections();
$company = $db['company'];
$portals = $db['portals'];
$auth = $_SESSION['auth_user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($company['name']) ?> — Digital Print & Cyber Cafe Portal</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
body { background: #f7f8fc; color: #1e293b; }

.navbar {
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  padding: 12px 4%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  z-index: 200;
  gap: 12px;
  flex-wrap: wrap;
}
.brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
.brand-logo {
  background: linear-gradient(135deg, #2563eb, #9333ea);
  color: #fff;
  font-weight: 800;
  font-size: 17px;
  padding: 7px 11px;
  border-radius: 9px;
}
.brand-info strong { display: block; font-size: 18px; color: #0f172a; }
.brand-info span { font-size: 11px; color: #64748b; }

.nav-menu { display: flex; gap: 18px; align-items: center; flex-wrap: wrap; }
.nav-menu a { text-decoration: none; color: #334155; font-size: 14px; font-weight: 500; }
.nav-menu a:hover { color: #2563eb; }

.nav-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.btn {
  text-decoration: none;
  border: none;
  border-radius: 20px;
  padding: 8px 15px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  display: inline-block;
}
.btn-portals { background: #ef4444; color: #fff; }
.btn-login { background: #0f172a; color: #fff; }
.btn-panel { background: #16a34a; color: #fff; }
.btn-logout { background: #fee2e2; color: #b91c1c; }

.container { max-width: 1240px; margin: 0 auto; padding: 18px 16px 60px; }

.social-strip {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 18px;
  font-size: 13px;
  color: #475569;
}
.social-pill {
  text-decoration: none;
  background: #fff;
  border: 1px solid #e2e8f0;
  padding: 5px 12px;
  border-radius: 20px;
  color: #0f172a;
  font-weight: 500;
}

.hero {
  background: linear-gradient(95deg, #d946ef 0%, #7c3aed 48%, #3b82f6 100%);
  color: #fff;
  border-radius: 18px;
  padding: 38px 22px;
  text-align: center;
  box-shadow: 0 12px 30px rgba(99, 102, 241, 0.22);
}
.hero h1 { font-size: 31px; font-weight: 800; margin-bottom: 10px; }
.hero p { font-size: 15px; max-width: 740px; margin: 0 auto; opacity: 0.96; line-height: 1.5; }

.search-box { max-width: 720px; margin: 22px auto 28px; position: relative; }
.search-box input {
  width: 100%;
  padding: 14px 18px 14px 44px;
  border-radius: 12px;
  border: 1px solid #cbd5e1;
  background: #fff;
  font-size: 15px;
  outline: none;
}
.search-box span { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #64748b; }

.sec-title {
  font-size: 19px;
  font-weight: 700;
  color: #0f172a;
  margin: 28px 0 15px;
  padding-left: 10px;
  border-left: 4px solid #6366f1;
}

.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(175px, 1fr)); gap: 14px; }
.card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 18px 12px;
  text-align: center;
  color: #1e293b;
  position: relative;
  transition: all 0.2s ease;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 136px;
  cursor: pointer;
}
.card:hover {
  transform: translateY(-3px);
  border-color: #818cf8;
  box-shadow: 0 10px 20px rgba(99, 102, 241, 0.12);
}
.badge {
  position: absolute;
  top: 9px;
  right: 9px;
  font-size: 10px;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: 12px;
  color: #fff;
}
.b-HOT { background: #ef4444; }
.b-AI { background: #2563eb; }
.b-NEW { background: #6366f1; }

.icon-box {
  width: 46px;
  height: 46px;
  border-radius: 12px;
  background: #eef2ff;
  color: #4f46e5;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  margin-bottom: 10px;
}
.card-title { font-size: 13.5px; font-weight: 600; color: #0f172a; line-height: 1.3; }
.card-sub { font-size: 11px; color: #64748b; margin-top: 4px; }

.modal-backdrop {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  align-items: center;
  justify-content: center;
  z-index: 500;
  padding: 16px;
}
.modal-backdrop.open { display: flex; }
.modal-box {
  background: #fff;
  border-radius: 16px;
  max-width: 440px;
  width: 100%;
  padding: 22px;
}
.modal-box h3 { margin-bottom: 8px; font-size: 18px; }
.modal-box p { font-size: 13.5px; color: #475569; margin-bottom: 16px; line-height: 1.5; }
.portal-option {
  display: block;
  text-decoration: none;
  background: #f8fafc;
  border: 1px solid #cbd5e1;
  border-radius: 10px;
  padding: 12px 14px;
  margin-bottom: 10px;
  color: #0f172a;
}
.portal-option strong { display: block; font-size: 14px; }
.portal-option span { font-size: 12px; color: #2563eb; }
.btn-close {
  background: #e2e8f0;
  color: #0f172a;
  border: none;
  padding: 9px 14px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  width: 100%;
}

footer {
  background: #0f172a;
  color: #cbd5e1;
  text-align: center;
  padding: 24px 16px;
  font-size: 13px;
  line-height: 1.7;
}
footer a { color: #93c5fd; text-decoration: none; margin: 0 8px; }

@media (max-width: 768px) {
  .nav-menu { display: none; }
  .hero h1 { font-size: 24px; }
}
</style>
</head>
<body>

<header class="navbar">
  <a href="index.php" class="brand">
    <div class="brand-logo">MP</div>
    <div class="brand-info">
      <strong><?= htmlspecialchars($company['name']) ?></strong>
      <span><?= htmlspecialchars($company['tagline']) ?></span>
    </div>
  </a>

  <nav class="nav-menu">
    <a href="#">Home</a>
    <a href="#sec-essential">Services</a>
    <a href="#sec-photo">Photo Tools</a>
    <a href="#sec-creative">Design</a>
    <a href="#sec-pdf">PDF Tools</a>
    <a href="#sec-portal">Portals</a>
  </nav>

 <div class="nav-right">
    <button type="button" class="btn btn-portals" onclick="openPortalsModal()">Portals</button>
    <?php if ($auth): ?>
      <a href="<?= $auth['role'] === 'admin' ? 'admin.php' : 'member.php' ?>" class="btn btn-panel">
        <?= $auth['role'] === 'admin' ? 'Admin Panel' : 'Member Panel' ?>
      </a>
      <a href="logout.php" class="btn btn-logout">Logout</a>
    <?php else: ?>
      <a href="https://mrpanseva.com" class="btn btn-login">Login</a>
    <?php endif; ?>
  </div>
</header>

<main class="container">
  <div class="social-strip">
    <span>— Updates & Support:</span>
    <a href="https://api.whatsapp.com/send/?phone=<?= urlencode($company['whatsapp']) ?>" target="_blank" class="social-pill">WhatsApp</a>
    <a href="<?= htmlspecialchars($company['youtube']) ?>" target="_blank" class="social-pill">YouTube</a>
    <a href="<?= htmlspecialchars($company['telegram']) ?>" target="_blank" class="social-pill">Telegram</a>
    <a href="member.php" class="social-pill">Plans & Razorpay</a>
  </div>

  <section class="hero">
    <h1>Digital Print & Cyber Cafe Ecosystem</h1>
    <p>45+ photo print, AI crop, PDF tools, design studio aur citizen services — bina login ke browse karein ya member/admin panel se full access lein.</p>
  </section>

  <div class="search-box">
    <span>🔍</span>
    <input type="text" id="searchInput" placeholder="Search ID card print, passport photo, PAN, PDF, design..." />
  </div>

  <div id="sectionsWrap"></div>
</main>

<div class="modal-backdrop" id="portalsModal">
  <div class="modal-box">
    <h3>Select Portal</h3>
    <p>Apne kaam ke hisaab se portal open karein:</p>
    <a href="<?= htmlspecialchars($portals['pan']) ?>" target="_blank" class="portal-option">
      <strong>PAN Portal</strong>
      <span><?= htmlspecialchars($portals['pan']) ?></span>
    </a>
    <a href="<?= htmlspecialchars($portals['print']) ?>" target="_blank" class="portal-option">
      <strong>Print Portal</strong>
      <span><?= htmlspecialchars($portals['print']) ?></span>
    </a>
    <a href="<?= htmlspecialchars($portals['printout']) ?>" target="_blank" class="portal-option">
      <strong>Print Out Portal</strong>
      <span><?= htmlspecialchars($portals['printout']) ?></span>
    </a>
    <button type="button" class="btn-close" onclick="closePortalsModal()">Close</button>
  </div>
</div>

<div class="modal-backdrop" id="toolModal">
  <div class="modal-box">
    <h3 id="toolTitle">Service</h3>
    <p id="toolDesc"></p>
    <button type="button" class="btn-close" onclick="closeToolModal()">OK</button>
  </div>
</div>

<footer>
  <div><strong><?= htmlspecialchars($company['name']) ?></strong> — <?= htmlspecialchars($company['address']) ?></div>
  <div>
    <?php if ($company['phone']): ?>Phone: <?= htmlspecialchars($company['phone']) ?><?php endif; ?>
    <?php if ($company['email']): ?> • Email: <?= htmlspecialchars($company['email']) ?><?php endif; ?>
  </div>
  <div>
    <?= htmlspecialchars($company['copyright']) ?>
    <a href="<?= htmlspecialchars($portals['pan']) ?>" target="_blank">PAN Portal</a> |
    <a href="<?= htmlspecialchars($portals['print']) ?>" target="_blank">Print Portal</a> |
    <a href="<?= htmlspecialchars($portals['printout']) ?>" target="_blank">Print Out</a> |
    <a href="login.php">Login</a>
  </div>
</footer>

<script>
const SECTIONS = <?= json_encode($sections, JSON_UNESCAPED_UNICODE) ?>;
const wrap = document.getElementById('sectionsWrap');

SECTIONS.forEach(sec => {
  const h2 = document.createElement('h2');
  h2.className = 'sec-title';
  h2.id = sec.id;
  h2.textContent = sec.title;

  const grid = document.createElement('div');
  grid.className = 'grid';

  sec.items.forEach(item => {
    const card = document.createElement('div');
    card.className = 'card';
    card.dataset.search = `${item.title} ${item.sub} ${sec.title}`.toLowerCase();
    const badge = item.badge ? `<span class="badge b-${item.badge}">${item.badge}</span>` : '';
    card.innerHTML = `
      ${badge}
      <div class="icon-box">${item.icon || '⚡'}</div>
      <div class="card-title">${item.title}</div>
      <div class="card-sub">${item.sub || ''}</div>
    `;
    card.addEventListener('click', () => {
      if (item.url && item.url.startsWith('http')) {
        window.open(item.url, '_blank');
      } else {
        document.getElementById('toolTitle').textContent = item.title;
        document.getElementById('toolDesc').textContent =
          `"${item.title}" (${item.sub || 'Tool'}) ready hai. Member Panel mein subscription active karke is tool ka use kar sakte hain.`;
        document.getElementById('toolModal').classList.add('open');
      }
    });
    grid.appendChild(card);
  });

  wrap.appendChild(h2);
  wrap.appendChild(grid);
});

document.getElementById('searchInput').addEventListener('input', function () {
  const q = this.value.toLowerCase().trim();
  document.querySelectorAll('.card').forEach(card => {
    card.style.display = card.dataset.search.includes(q) ? 'flex' : 'none';
  });
});

function openPortalsModal() { document.getElementById('portalsModal').classList.add('open'); }
function closePortalsModal() { document.getElementById('portalsModal').classList.remove('open'); }
function closeToolModal() { document.getElementById('toolModal').classList.remove('open'); }
</script>
</body>
</html>