<?php
require_once __DIR__ . '/includes/store.php';
$db = load_db();
$company = $db['company'];
$msg = '';

if (isset($_POST['register_member'])) {
    $name     = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || $username === '' || $password === '') {
        $msg = '<div class="err">Sabhi zaroori fields bharein.</div>';
    } elseif ($password !== $confirm) {
        $msg = '<div class="err">Password aur Confirm Password match nahi kar rahe.</div>';
    } elseif (find_user_by_username($db, $username)) {
        $msg = '<div class="err">Ye username pehle se registered hai. Dusra username chunein.</div>';
    } else {
        $maxId = 0;
        foreach ($db['users'] as $u) {
            if ((int)$u['id'] > $maxId) $maxId = (int)$u['id'];
        }
        $trialDays = (int)($db['plans']['Trial']['days'] ?? 7);

        $db['users'][] = [
            'id'         => $maxId + 1,
            'name'       => $name,
            'username'   => $username,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'role'       => 'member',
            'phone'      => $phone,
            'plan'       => 'Trial',
            'expires_at' => date('Y-m-d', time() + ($trialDays * 86400)),
            'status'     => 'active'
        ];
        save_db($db);

        session_regenerate_id(true);
        $_SESSION['auth_user'] = [
            'id'       => $maxId + 1,
            'name'     => $name,
            'username' => $username,
            'role'     => 'member'
        ];
        header('Location: member.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($company['name']) ?> — Member Register</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
body {
  min-height: 100vh;
  background: radial-gradient(circle at top right, #1d4ed8, #0f172a 55%, #020617);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  color: #fff;
}
.card {
  width: 100%;
  max-width: 450px;
  background: rgba(15, 23, 42, 0.94);
  border: 1px solid rgba(148, 163, 184, 0.25);
  border-radius: 18px;
  padding: 30px 24px;
}
h1 { font-size: 24px; margin-bottom: 6px; }
p.sub { font-size: 13px; color: #94a3b8; margin-bottom: 18px; }
.err {
  background: rgba(239, 68, 68, 0.16);
  border: 1px solid #ef4444;
  color: #fecaca;
  padding: 10px 12px;
  border-radius: 10px;
  font-size: 13px;
  margin-bottom: 14px;
}
label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 5px; font-weight: 600; }
input {
  width: 100%;
  padding: 11px 13px;
  border-radius: 10px;
  border: 1px solid #334155;
  background: #020617;
  color: #fff;
  font-size: 14px;
  margin-bottom: 14px;
  outline: none;
}
input:focus { border-color: #3b82f6; }
button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 11px;
  background: linear-gradient(90deg, #2563eb, #7c3aed);
  color: #fff;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
}
.foot { margin-top: 16px; display: flex; justify-content: space-between; font-size: 13px; }
.foot a { color: #93c5fd; text-decoration: none; }
</style>
</head>
<body>
  <div class="card">
    <h1>Create Member Account</h1>
    <p class="sub">Register karein aur <?= htmlspecialchars($company['name']) ?> member panel + plans access karein.</p>

    <?= $msg ?>

    <form method="post">
      <label>Full Name / Cyber Cafe Name *</label>
      <input type="text" name="name" required placeholder="Apna naam ya shop naam">

      <label>Username *</label>
      <input type="text" name="username" required placeholder="Unique username">

      <label>Mobile / WhatsApp Number</label>
      <input type="text" name="phone" placeholder="+91...">

      <label>Password *</label>
      <input type="password" name="password" required placeholder="Password banayein">

      <label>Confirm Password *</label>
      <input type="password" name="confirm_password" required placeholder="Password dobara likhein">

      <button type="submit" name="register_member">Register & Continue</button>
    </form>

    <div class="foot">
      <a href="login.php">Already registered? Login</a>
      <a href="index.php">← Home</a>
    </div>
  </div>
</body>
</html>