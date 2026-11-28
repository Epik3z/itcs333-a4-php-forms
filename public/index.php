<?php
declare(strict_types=1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

// Escape a value for safe HTML output (text and attribute contexts). 
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/// Read a POST field as a string (arrays / missing keys become '').
function post_str(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? $v : '';
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = [
        'name'    => post_str('name'),
        'email'   => post_str('email'),
        'message' => post_str('message'),
    ];

    $name    = trim($values['name']);
    $email   = trim($values['email']);
    $message = trim($values['message']);

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if ($errors === []) {
        // Post/Redirect/Get: never render a success page directly from a POST.
        header('Location: index.php?sent=1', true, 303);
        exit;
    }
    // Invalid: fall through and re-render the form (HTTP 200) with errors.
}

$sent = ($_SERVER['REQUEST_METHOD'] === 'GET') && (($_GET['sent'] ?? '') === '1');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
  <style>
    body { font-family: sans-serif; max-width: 480px; margin: 2rem auto; }
    label { display: block; margin-bottom: 1rem; }
    input, textarea { display: block; width: 100%; padding: .4rem; box-sizing: border-box; }
    .error { color: #b00020; font-size: .9rem; }
    .success { color: #1b5e20; background: #e8f5e9; padding: .75rem; }
  </style>
</head>
<body>
  <h1>Contact Us</h1>

  <?php if ($sent): ?>
    <p class="success">Thank you! Your message has been sent.</p>
  <?php endif; ?>

  <form method="post" action="index.php" novalidate>
    <label>Name
      <input type="text" name="name" value="<?= e($values['name']) ?>">
      <?php if (isset($errors['name'])): ?>
        <span class="error"><?= e($errors['name']) ?></span>
      <?php endif; ?>
    </label>

    <label>Email
      <input type="email" name="email" value="<?= e($values['email']) ?>">
      <?php if (isset($errors['email'])): ?>
        <span class="error"><?= e($errors['email']) ?></span>
      <?php endif; ?>
    </label>

    <label>Message
      <textarea name="message" rows="6"><?= e($values['message']) ?></textarea>
      <?php if (isset($errors['message'])): ?>
        <span class="error"><?= e($errors['message']) ?></span>
      <?php endif; ?>
    </label>

    <button type="submit">Send</button>
  </form>
</body>
</html>