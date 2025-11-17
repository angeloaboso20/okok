<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Lost & Found</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h1>Contact Admin</h1>
  <form method="POST" action="send_contact.php">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit">📩 Send Message</button>
     <a href="index.php" class="back-btn">⬅ Back to Home</a>
  </form>
</div>
</body>
</html>
