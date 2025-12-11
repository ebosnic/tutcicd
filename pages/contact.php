<?php
declare(strict_types=1);

$submitted = false;
$success = false;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $errorMessage = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {
        // Build email
        $to      = "enes@bosnic.net";
        $subject = "New message from TUTCICD contact form";
        $body    =
            "Name: {$name}\n".
            "Email: {$email}\n\n".
            "Message:\n{$message}\n";

        $headers =
            "From: TUTCICD Contact <no-reply@bosnic.net>\r\n" .
            "Reply-To: {$email}\r\n" .
            "X-Mailer: PHP/" . phpversion();

        // Send using internal MTA (postfix/sendmail)
        if (mail($to, $subject, $body, $headers)) {
            $success = true;
        } else {
            $errorMessage = 'Unable to send email. Server mail() failed.';
        }
    }
}
?>

<article class="page page-contact">
  <h1>Contact</h1>
  <p>If you would like to schedule a meeting or discuss a project, please use the form below.</p>

  <?php if ($submitted): ?>
      <?php if ($success): ?>
          <div class="form-success">
              <p>Your message has been sent successfully.</p>
          </div>
      <?php else: ?>
          <div class="form-error">
              <p><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
      <?php endif; ?>
  <?php endif; ?>

  <form method="post" class="contact-form">
      <div class="form-group">
          <label for="name">Full name</label>
          <input type="text" id="name" name="name"
                 value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
      </div>

      <div class="form-group">
          <label for="email">Email address</label>
          <input type="email" id="email" name="email"
                 value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
      </div>

      <div class="form-group">
          <label for="message">Message / question</label>
          <textarea id="message" name="message" rows="6" required><?php
              echo htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8');
          ?></textarea>
      </div>

      <button type="submit" class="btn-submit">Send Message</button>
  </form>
</article>
