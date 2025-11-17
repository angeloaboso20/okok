<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
  echo "<div style='text-align:center; font-family:sans-serif; margin-top:50px;'>
          <h2>✅ Message submitted successfully!</h2>
          <p>Thank you for contacting us. We'll get back to you soon.</p>
          <a href='index.php' style='background:#007bff;color:white;padding:10px 20px;
          border-radius:6px;text-decoration:none;'>🏠 Back to Home</a>
        </div>";
}
?>
