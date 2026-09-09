<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$name = $age = $email = '';
$errors = [];
$success = false;

if ($_POST) {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $email = $_POST['email'] ?? '';

    if (!$name) $errors['name'] = 'Имя обязательно';
    if (!$age || !is_numeric($age) || $age < 1 || $age > 120)
        $errors['age'] = 'Возраст должен быть от 1 до 120';
    if (!$email || strpos($email, '@') === false)
        $errors['email'] = 'Email должен содержать @';

    if (!$errors) $success = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Форма</title>
</head>
<body>

<?php if ($success): ?>
    <h3>Добро пожаловать, <?= $name ?>! Ваш возраст: <?= $age ?>, email: <?= $email ?></h3>
    <hr>
<?php endif; ?>

<form method="POST">
    Имя *<br>
    <input type="text" name="name" value="<?= $name ?>">
    <?php if (isset($errors['name'])): ?><br><b style="color:red"><?= $errors['name'] ?></b><?php endif; ?>
    <br><br>

    Возраст *<br>
    <input type="text" name="age" value="<?= $age ?>">
    <?php if (isset($errors['age'])): ?><br><b style="color:red"><?= $errors['age'] ?></b><?php endif; ?>
    <br><br>

    Email *<br>
    <input type="text" name="email" value="<?= $email ?>">
    <?php if (isset($errors['email'])): ?><br><b style="color:red"><?= $errors['email'] ?></b><?php endif; ?>
    <br><br>

    <input type="submit" value="Отправить">
    <input type="reset" value="Очистить">
</form>

</body>
</html>