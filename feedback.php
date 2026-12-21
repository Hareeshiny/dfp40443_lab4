
<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

$name = trim((string) filter_input(INPUT_POST, 'name'));
$email = trim((string) filter_input(INPUT_POST, 'email'));
$phone = trim((string) filter_input(INPUT_POST, 'phone'));
$ratingInput = trim((string) filter_input(INPUT_POST, 'rating'));

$rating = filter_var($ratingInput, FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 1,
        'max_range' => 5
    ]
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check CSRF token
    if (!isValidToken((string) filter_input(INPUT_POST, 'token'))) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    // Check name
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    // Check email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Masukkan alamat e-mel yang sah.';
    }

    // Check phone number
    if ($phone === '' || !preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors[] = 'Masukkan nombor telefon yang sah (10 hingga 11 digit).';
    }

    // Check rating
    if ($rating === false) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    // Check CAPTCHA
    if (!isCorrectCaptcha(trim((string) filter_input(INPUT_POST, 'captcha')))) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    $success = empty($errors);
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maklum Balas</title>
</head>

<body>

<h1>Maklum Balas Kursus</h1>

<?php if ($success): ?>

    <p>Terima kasih, <?= escape($name) ?>.</p>
    <p>E-mel: <?= escape($email) ?></p>
    <p>Nombor Telefon: <?= escape($phone) ?></p>
    <p>Penilaian anda: <?= $rating ?>.</p>

<?php else: ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;">
            <?= escape($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post">

        <input type="hidden" name="token" value="<?= csrfToken() ?>">

        <p>
            Nama:
            <input type="text" name="name"
                   value="<?= escape($name) ?>">
        </p>

        <p>
            E-mel:
            <input type="text" name="email"
                   value="<?= escape($email) ?>">
        </p>

        <p>
            Nombor Telefon:
            <input type="text" name="phone"
                   value="<?= escape($phone) ?>">
        </p>

        <p>
            Penilaian (1–5):
            <input type="text" name="rating"
                   value="<?= escape($ratingInput) ?>">
        </p>

        <p>
            Berapakah <?= newCaptcha() ?>?
            <input type="text" name="captcha">
        </p>

        <button type="submit">Hantar</button>

    </form>

<?php endif; ?>

</body>
</html>
