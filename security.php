
<?php

session_start();

// Menukarkan teks kepada format yang selamat
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Menghasilkan token keselamatan
function csrfToken(): string
{
    if (!isset($_SESSION['csrfToken'])) {
        $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrfToken'];
}

// Memeriksa token yang dihantar
function isValidToken(string $value): bool
{
    return hash_equals(csrfToken(), $value);
}

// Menghasilkan soalan CAPTCHA secara rawak
function newCaptcha(): string
{
    $numberOne = random_int(1, 9);
    $numberTwo = random_int(1, 9);

    $_SESSION['captchaAnswer'] = $numberOne + $numberTwo;

    return $numberOne . ' + ' . $numberTwo;
}

// Menyemak jawapan CAPTCHA
function isCorrectCaptcha(string $input): bool
{
    $answer = $_SESSION['captchaAnswer'] ?? null;

    unset($_SESSION['captchaAnswer']);

    return $answer !== null && $input === (string) $answer;
}

?>
