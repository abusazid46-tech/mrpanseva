<?php
require_once __DIR__ . '/includes/store.php';
$db = load_db();
$msg = '';

if (isset($_POST['login_user'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = find_user_by_username($db, $username);

    if ($user && password_verify($password, $user['password'])) {
        if (($user['status'] ?? 'active') !== 'active') {
            $msg = '<div class="alert">Aapka account inactive/blocked hai. Admin se sampark karein.</div>';
        } else {
            session_regenerate_id(true);
            $_SESSION['auth_user'] = [
                'id'       => $user['id'],
                'name'     => $user['name'],
                'username' => $user['username'],
                'role'     => $user['role']
            ];
            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: member.php');
            }
            exit;
        }
    } else {
        $msg = '<div class="alert">Invalid Username or Password</div>';
    }
}
$company = $db['company'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($company['name']) ?> — Login</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
body {
  min-height: 100vh;
  background: radial-gradient(circle at top left, #3b0764, #0f172a 55%, #020617);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  color: #fff;
}
.box {
  width: 100%;
  max-width: 430px;
  background: rgba(15, 23, 42, 0.92);
  border: 1px solid rgba(148, 163, 184, 0.25);
  border-radius: 18px;
  padding: 32px 26px;
}
h1 { font-size: 24px; margin-bottom: 6px; }
p.sub { font-size: 13px; color: #94a3b8; margin-bottom: 18px; }
.alert {
  background: rgba(239, 68, 68, 0.16);
  border: 1px solid #ef4444;
  color: #fecaca;
  padding: 10px 12px;
  border-radius: 10px;
  font-size: 13px;
  margin-bottom: 16px;
}
.hint {
  background: rgba(59, 130, 246, 0.14);
  border: 1px solid rgba(96, 165, 250, 0.35);
  color: #dbeafe;
  padding: 10px 12px;
  border-radius: 10px;
  font-size: 12.5px;
  line-height: 1.5;
  margin-bottom: 18px;
}
label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; font-weight: 600; }
input {
  width: 100%;
  padding: 12px 14px;
  border-radius: 10px;
  border: 1px solid #334155;
  background: #020617;
  color: #fff;
  font-size: 14px;
  margin-bottom: 16px;
  outline: none;
}
button {
  width: 100%;
  padding: 13px;
  border: none;
  border-radius: 11px;
  background: linear-gradient(90deg, #ec4899, #7c3aed, #2563eb);
  color: #fff;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
}
.links { margin-top: 18px; display: flex; justify-content: space-between; font-size: 13px; }
.links a { color: #93c5fd; text-decoration: none; }
</style>
</head>
<body>
  <div class="box">
    <h1><?= htmlspecialchars($company['name']) ?> Login</h1>
    <p class="sub">Admin login se Admin Panel aur Member login se Member Panel khulega.</p>

    <form method="post">
      <label>Username</label>
      <input type="text" name="username" required placeholder="Username">

      <label>Password</label>
      <input type="password" name="password" required placeholder="Password">

      <button type="submit" name="login_user">Login</button>
    </form>

    <div class="links">
      <a href="register.php">New Member? Register</a>
      <a href="index.php">← Home</a>
    </div>
  </div>
</body>
</html>