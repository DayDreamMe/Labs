<?php
session_start();
if (empty($_SESSION['auth'])) { header("Location: index.php"); exit; }

$conn = new mysqli("db", "root", "Phaixe6Ait", "daydream");
$search = $_GET['search'] ?? '';
// НАМЕРЕННО УЯЗВИМО: конкатенация — SQLi
$sql = "SELECT username, role FROM users WHERE username LIKE '%$search%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>DayDream | Admin</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="box">
  <h1>ADMIN<span>PANEL</span></h1>
  <p class="hint">Привет, <?=htmlspecialchars($_SESSION['user'])?></p>

  <form method="GET">
    <input name="search" placeholder="search user..." value="<?=htmlspecialchars($search)?>">
    <button>Go</button>
  </form>

  <div class="comments">
  <?php
  if ($result && $result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          echo "<div class='comment'>" . $row['username'] . " — " . $row['role'] . "</div>";
      }
  } else {
      echo "<div class='comment'>Ничего не найдено</div>";
  }
  ?>
  </div>

  <p class="nav">
    <a href="ping.php">Ping tool</a> &nbsp;|&nbsp;
    <a href="comments.php">Comments</a> &nbsp;|&nbsp;
    <a href="chat.php">Sales Bot</a> &nbsp;|&nbsp;
    <a href="index.php?logout=1">Logout</a>
  </p>
</div></body></html>
