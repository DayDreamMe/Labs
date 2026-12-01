<?php
$conn = new mysqli("db", "root", "Phaixe6Ait", "daydream");
if ($conn->connect_error) die("DB error");

$content = $_POST['content'] ?? '';
if ($content !== '') {
    $stmt = $conn->prepare("INSERT INTO comments (author, content) VALUES ('guest', ?)");
    $stmt->bind_param("s", $content);
    $stmt->execute();
}
$res = $conn->query("SELECT content FROM comments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>DayDream | Guestbook</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="box">
  <h1>GUEST<span>BOOK</span></h1>
  <p class="hint">Оставьте комментарий</p>
  <form method="POST">
    <textarea name="content" placeholder="Ваш комментарий..." required></textarea>
    <button>Post</button>
  </form>
  <div class="comments">
    <?php while($row = $res->fetch_assoc()): ?>
      <div class="comment"><?= $row['content'] ?></div>
      <!-- НАМЕРЕННО УЯЗВИМО: без htmlspecialchars — это XSS для студентов -->
    <?php endwhile; ?>
  </div>
  <p class="nav"><a href="admin.php">← Назад в админку</a></p>
</div></body></html>
