<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    // Example: store or email (for now, just echo)
    echo "Thank you, $name. Your message has been received.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact - Darul Ifta Al Furqan</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="header">
    <div class="logo">
      <img src="assets/images/logo.png" alt="Darul Ifta Al Furqan">
      <span>Darul Ifta Al Furqan</span>
    </div>
  </header>

  <section class="about">
    <h2>Contact Us</h2>
    <form method="post" action="contact.php">
      <input type="text" name="name" placeholder="Your Name" required><br><br>
      <input type="email" name="email" placeholder="Your Email" required><br><br>
      <textarea name="message" placeholder="Your Message" required></textarea><br><br>
      <button type="submit">Send</button>
    </form>
  </section>

  <footer class="footer">
    <p>&copy; 2025 Darul Ifta Al Furqan</p>
  </footer>
</body>
</html>
