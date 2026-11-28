
<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

$name = "";
$email = "";
$message = "";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $message = $_POST["message"] ?? "";

    // Validate name
    if (!validate_required($name)) {
        $errors["name"] = "Name is required.";
    } elseif (!validate_length($name, 2, 60)) {
        $errors["name"] = "Name must be between 2 and 60 characters.";
    }

    // Validate email
    if (!validate_email($email)) {
        $errors["email"] = "Invalid email address.";
    }

    // Validate message
    if (!validate_required($message)) {
        $errors["message"] = "Message is required.";
    } elseif (!validate_length($message, 10, 1000)) {
        $errors["message"] = "Message must be between 10 and 1000 characters.";
    }

    // Redirect if there are no errors
    if (empty($errors)) {
        header("Location: success.php", true, 303);
        exit;
    }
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

        <label>Name
            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            >
        </label>

        <?php if (isset($errors["name"])): ?>
            <p><?= htmlspecialchars($errors["name"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <br>

        <label>Email
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
            >
        </label>

        <?php if (isset($errors["email"])): ?>
            <p><?= htmlspecialchars($errors["email"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <br>

        <label>Message
            <textarea name="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>
        </label>

        <?php if (isset($errors["message"])): ?>
            <p><?= htmlspecialchars($errors["message"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <br>

        <button type="submit">Send</button>

    </form>

</body>
</html>
