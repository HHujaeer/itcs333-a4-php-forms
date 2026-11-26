<?php
declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

function e(string $v): string {
    return htmlspecialchars($v);
}

function post_str(string $key): string {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($values as $field => $_) {
        $values[$field] = post_str($field);
    }

    if (!validate_required($values['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($values['email'])) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($values['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if ($errors === []) {
        header('Location: index.php?sent=1', true, 303);
        exit;
    }
}

$sent = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && ($_GET['sent'] ?? '') === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
  <style>
    .error { color: #b00020; font-size: .9em; display: block; }
    .success { color: #0a6b2d; }
    label { display: block; margin-bottom: 1em; }
  </style>
</head>
<body>
  <h1>Contact Us</h1>

<?php if ($sent): ?>
  <p class="success" role="status">Thanks! Your message has been sent.</p>
  <p><a href="index.php">Send another message</a></p>
<?php else: ?>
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
<?php endif; ?>
</body>
</html>
