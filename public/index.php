<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$values = [
    'name' => '',
    'email' => '',
    'message' => '',
];

$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach (['name', 'email', 'message'] as $field) {
        $input = $_POST[$field] ?? '';
        $values[$field] = is_string($input) ? trim($input) : '';
    }

    if (!validate_required($values['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($values['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if ($errors === []) {
        header('Location: success.php', true, 303);
        exit;
    }

    http_response_code(200);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>

  <form method="post" action="index.php">
    <label for="name">Name</label>
    <input
      type="text"
      id="name"
      name="name"
      minlength="2"
      maxlength="60"
      required
      value="<?= escape($values['name']) ?>"
    >
    <?php if (isset($errors['name'])): ?>
      <p><?= escape($errors['name']) ?></p>
    <?php endif; ?>
    <br>

    <label for="email">Email</label>
    <input
      type="email"
      id="email"
      name="email"
      required
      value="<?= escape($values['email']) ?>"
    >
    <?php if (isset($errors['email'])): ?>
      <p><?= escape($errors['email']) ?></p>
    <?php endif; ?>
    <br>

    <label for="message">Message</label>
    <textarea
      id="message"
      name="message"
      minlength="10"
      maxlength="1000"
      required
    ><?= escape($values['message']) ?></textarea>
    <?php if (isset($errors['message'])): ?>
      <p><?= escape($errors['message']) ?></p>
    <?php endif; ?>
    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>