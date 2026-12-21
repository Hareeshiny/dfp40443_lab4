
<?php
require_once __DIR__ . '/security.php';

$errorList = [];
$isSuccess = false;

$studentName = trim((string) filter_input(INPUT_POST, 'name'));
$studentEmail = trim((string) filter_input(INPUT_POST, 'email'));

$studentRating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 1,
        'max_range' => 5
    ]
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = (string) filter_input(INPUT_POST, 'token');

    if (!isValidToken($submittedToken)) {
        http_response_code(403);
        exit('Permintaan tidak dibenarkan.');
    }

    if (empty($studentName) || mb_strlen($studentName) > 50) {
        $errorList[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    if (!filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
        $errorList[] = 'Masukkan alamat e-mel yang sah.';
    }

    if ($studentRating === false || $studentRating === null) {
        $errorList[] = 'Beri penilaian dari 1 hingga 5.';
    }

    $captchaInput = trim((string) filter_input(INPUT_POST, 'captcha'));

    if (!isCorrectCaptcha($captchaInput)) {
        $errorList[] = 'Jawapan CAPTCHA salah.';
    }

    $isSuccess = count($errorList) === 0;
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Maklum Balas</title>
</head>

<body>

<h1>Maklum Balas Kursus</h1>

<?php if ($isSuccess): ?>

    <p>Terima kasih, <?= escape($studentName) ?>.</p>
    <p>Penilaian anda: <?= $studentRating ?>.</p>

<?php else: ?>

    <?php foreach ($errorList as $message): ?>
        <p style="color: red;">
            <?= escape($message) ?>
        </p>
    <?php endforeach; ?>

    <form action="" method="post">

        <input type="hidden" name="token"
               value="<?= csrfToken() ?>">

        <p>
            Nama:
            <input type="text" name="name"
                   value="<?= escape($studentName) ?>">
        </p>

        <p>
            E-mel:
            <input type="email" name="email"
                   value="<?= escape($studentEmail) ?>">
        </p>

        <p>
            Penilaian (1–5):
            <input type="number" name="rating"
                   min="1" max="5"
                   value="<?= escape((string) $studentRating) ?>">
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
