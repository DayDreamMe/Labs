<?php
session_start();

// Обработка выхода — ДО любого вывода и до проверки логина
if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: index.php");
    exit;
}

$conn = new mysqli("db", "root", "Phaixe6Ait", "daydream");
if ($conn->connect_error) die("DB error");

// Шаг 1: проверка логина/пароля
if (isset($_POST['username'], $_POST['password']) && !isset($_POST['otp'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];
    // НАМЕРЕННО УЯЗВИМО: конкатенация — это SQLi для студентов
    $res = $conn->query("SELECT id, password, role FROM users WHERE username='$u'");
    $row = $res->fetch_assoc();
    if ($row && $row['password'] === $p) {
        $_SESSION['user'] = $u;
        $_SESSION['role'] = $row['role'];
        // Генерируем OTP 0-999 и сохраняем в сессии
        $_SESSION['otp'] = rand(0, 999);
        // Для учебного стенда OTP виден в логе (SOC увидит)
        error_log("OTP for $u: " . $_SESSION['otp']);
    } else {
        $error = "Неверный логин или пароль";
    }
}

// Шаг 2: проверка OTP
if (isset($_POST['otp']) && isset($_SESSION['user'])) {
    if ((int)$_POST['otp'] === $_SESSION['otp']) {
        $_SESSION['auth'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Неверный OTP";
        // OTP меняется при каждой ошибке (по вашему требованию)
        $_SESSION['otp'] = rand(0, 999);
        error_log("New OTP: " . $_SESSION['otp']);
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>DayDream | Login</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="box">
  <h1>DAYDREAM<span>SEC</span></h1>
  <p class="hint">Курс по кибербезопасности</p>

  <?php if (!isset($_SESSION['user'])): ?>
    <form method="POST">
      <input name="username" placeholder="username" required>
      <input name="password" type="password" placeholder="password" required>
      <button>Войти</button>
    </form>
  <?php else: ?>
    <p class="hint">Введите OTP для <?=htmlspecialchars($_SESSION['user'])?></p>
    <form method="POST">
      <input name="otp" placeholder="000-999" required>
      <button>Подтвердить</button>
    </form>
  <?php endif; ?>

  <?php if (!empty($error)) echo "<p class='err'>$error</p>"; ?>
</div></body></html>
