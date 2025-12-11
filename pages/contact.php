<?php
declare(strict_types=1);

/*
  Contact page with a professional contact form.
  Uses PHPMailer (already present in your project as you stated).

  IMPORTANT:
  Adjust the PHPMailer SMTP settings in the section marked
  === CONFIGURE YOUR SMTP HERE ===
*/

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';   // adapt path if needed

$submitted = false;
$success = false;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submitted = true;

    // sanitize inputs
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $errorMessage = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {

        // send email via PHPMailer
        $mail = new PHPMailer(true);

        try {
            // === CONFIGURE YOUR SMTP HERE ===
            $mail->isSMTP();
            $mail->Host       = 'smtp.yourhost.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'smtp_username_here';
            $mail->Password   = 'smtp_password_here';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            // ==================================

            $mail->setFrom('no-reply@bosnic.net', 'TUTCICD Contact Form');
            $mail->addReplyTo($email, $name);
            $mail->addAddress('enes@bosnic.net', 'n00b & schmoe');

            $mail->Subject = "New message from TUTCICD contact form";
            $mail->Body    =
                "Name: {$name}\n".
                "Email: {$email}\n\n".
                "Message:\n{$message}\n";

            $mail->send();
            $success = true;

        } catch (Exception $e) {
            $errorMessage = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
?>

<article class="page page-contact">
  <h1>Contact</h1>
  <p>If you would like to schedule a meeting, discuss a project opportunity, or reach out for recruitment, please use the form below. You will receive a response as soon as possible.</p>

  <?php if ($submitted): ?>
      <?php if ($success): ?>
          <div class="form-success">
              <p>Thank you. Your message has been sent successfully.</p>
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
          <input
              type="text"
              id="name"
              name="name"
              value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              required
          >
      </div>

      <div class="form-group">
          <label for="email">Email address</label>
          <input
              type="email"
              id="email"
              name="email"
              value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              required
          >
      </div>

      <div class="form-group">
          <label for="message">Message / question</label>
          <textarea
              id="message"
              name="message"
              rows="6"
              required
          ><?php echo htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
      </div>

      <button type="submit" class="btn-submit">Send Message</button>
  </form>
</article>
