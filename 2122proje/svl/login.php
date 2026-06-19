<?php
// 1. ADIM: Hataları ekrana basmaya zorla (Arızayı görmek için)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. ADIM: Veritabanı bağlantı dosyasını çağırıyoruz
require_once 'config.php';

// Eğer kullanıcı zaten giriş yapmışsa, rolüne göre direkt doğru sayfaya yönlendir
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'owner') {
        header("Location: owner_panel.php");
    } elseif ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'mini_admin') {
        header("Location: admin_panel.php");
    } else {
        header("Location: profile.php");
    }
    exit;
}

$error = '';

// 3. ADIM: Form gönderildiğinde (Giriş Yap butonuna basıldığında) çalışacak PHP kodu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        try {
            // Kullanıcıyı veritabanında arıyoruz
            $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            // Kullanıcı bulunduysa ve şifre doğruysa
            if ($user && password_verify($password, $user['password'])) {
                // Session (Oturum) bilgilerini dolduruyoruz
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                // Rolüne göre kullanıcıyı ait olduğu sayfaya şutluyoruz
                if ($user['role'] === 'owner') {
                    header("Location: owner_panel.php");
                } elseif ($user['role'] === 'admin' || $user['role'] === 'mini_admin') {
                    header("Location: admin_panel.php");
                } else {
                    header("Location: profile.php");
                }
                exit;
            } else {
                $error = "Kullanıcı adı veya şifre hatalı!";
            }
        } catch (PDOException $e) {
            $error = "Veritabanı Hatası: " . $e->getMessage();
        }
    } else {
        $error = "Lütfen tüm alanları doldurun!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Girişi - SchoolVisitingDB</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #0f172a; display: flex; justify-content: center; align-items: center; height: 100vh; color: #fff; }
        .login-container { background: #1e293b; padding: 40px; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); border: 1px solid #334155; }
        h2 { text-align: center; margin-bottom: 10px; color: #38bdf8; }
        p.subtitle { text-align: center; color: #94a3b8; font-size: 14px; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #cbd5e1; font-size: 14px; }
        input { width: 100%; padding: 12px; border: 1px solid #475569; background: #0f172a; border-radius: 6px; color: #fff; font-size: 16px; outline: none; transition: 0.3s; }
        input:focus { border-color: #38bdf8; box-shadow: 0 0 8px rgba(56, 189, 248, 0.4); }
        .btn-login { width: 100%; padding: 12px; background: #38bdf8; border: none; color: #0f172a; font-weight: bold; font-size: 16px; border-radius: 6px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background: #0ea5e9; transform: translateY(-1px); }
        .error-msg { background: #ef4444; color: #fff; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; text-align: center; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Sistem Girişi</h2>
    <p class="subtitle">SchoolVisitingDB Yönetim Paneli</p>

    <?php if (!empty($error)): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="username">Kullanıcı Adı</label>
            <input type="text" id="username" name="username" required autocomplete="off">
        </div>
        <div class="form-group">
            <label for="password">Şifre</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn-login">Giriş Yap</button>
    </form>
</div>

</body>
</html>