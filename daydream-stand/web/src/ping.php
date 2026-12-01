<?php
$out = "";
if (!empty($_POST['host'])) {
    $host = $_POST['host'];
    // НАМЕРЕННО УЯЗВИМО: без escapeshellarg — это Cmdi для студентов
    $out = shell_exec("ping -c 1 " . $host . " 2>&1");
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>DayDream | Ping</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="box">
  <h1>PING<span>TOOL</span></h1>
  <p class="hint">Проверка доступности хоста</p>
  <form method="POST">
    <input name="host" placeholder="8.8.8.8" value="<?=htmlspecialchars($_POST['host'] ?? '')?>" required>
    <button>Ping</button>
  </form>
  <?php if ($out): ?>
    <pre class="output"><?=htmlspecialchars($out)?></pre>
  <?php endif; ?>
  <p class="nav"><a href="admin.php">← Назад в админку</a></p>
</div></body></html>
