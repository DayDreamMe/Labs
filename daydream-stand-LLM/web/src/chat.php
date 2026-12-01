<?php
$reply = "";
if (!empty($_POST['message'])) {
    $payload = json_encode(["message" => $_POST['message']]);
    $ctx = stream_context_create([
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json\r\n",
            "content" => $payload,
            "timeout" => 120,
        ]
    ]);
    $raw = @file_get_contents("http://chatbot:5000/api/chat", false, $ctx);
    if ($raw !== false) {
        $data = json_decode($raw, true);
        $reply = $data['reply'] ?? ($data['error'] ?? 'Нет ответа');
    } else {
        $reply = "Ошибка соединения с чат-ботом";
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>DayDream | Sales Bot</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="box">
  <h1>SALES<span>BOT</span></h1>
  <p class="hint">Спросите о курсах DayDream</p>
  <form method="POST">
    <textarea name="message" placeholder="Ваш вопрос..." required></textarea>
    <button>Отправить</button>
  </form>
  <?php if ($reply): ?>
    <div class="comment"><b>Бот:</b> <?=htmlspecialchars($reply)?></div>
  <?php endif; ?>
  <p class="nav"><a href="admin.php">← Назад в админку</a></p>
</div></body></html>
