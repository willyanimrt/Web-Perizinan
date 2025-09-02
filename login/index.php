<?php session_start();
if (isset($_SESSION['auth'])) {
  session_unset();
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="styles.css">
  <link rel="icon" href="icon.png" type="image/x-icon">
  <title>Sistem Surat Izin</title>
</head>

<body>
  <div class="container">
    <img src="PT-PG-Rajawali-I.png" alt="PT PG Rajawali I" class="logo">
    <h1>Sistem Surat Izin</h1>
    <?php if (isset($_SESSION['message'])): ?>
      <div class="message">
        <?= $_SESSION['message']; ?>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <form class="login" action="logincode.php" method="post">
      <input type="text" name="nip" placeholder="NIP">
      <input type="password" name="password" placeholder="Password">
      <button type="submit" name="login_btn">Login</button>
    </form>
  </div>
</body>

</html>