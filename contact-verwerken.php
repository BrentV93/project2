<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/PHPMailer/Exception.php';
require __DIR__ . '/vendor/PHPMailer/PHPMailer.php';
require __DIR__ . '/vendor/PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Deze pagina kan niet rechtstreeks worden geopend.");
}

$naam = trim($_POST["naam"] ?? "");
$email = trim($_POST["email"] ?? "");
$skills = trim($_POST["skills"] ?? "");
$vraag = trim($_POST["vraag"] ?? "");

// Honeypot tegen spambots
$website = trim($_POST["website"] ?? "");

if ($website !== "") {
    http_response_code(200);
    exit("Bedankt! Je bericht werd ontvangen.");
}

$toegestaneSkills = [
    "html", "css", "bootstrap", "csharp", "sql", "andere"
];

if (
    $naam === "" ||
    mb_strlen($naam) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 254 ||
    !in_array($skills, $toegestaneSkills, true) ||
    $vraag === "" ||
    mb_strlen($vraag) > 5000
) {
    http_response_code(400);
    exit("Controleer de ingevulde gegevens.");
}

$ontvanger = "brentverheyden@outlook.com";

$onderwerp = "Nieuw bericht via mijn portfolio";

$bericht = "Nieuw bericht via het contactformulier:\n\n";
$bericht .= "Naam: " . $naam . "\n";
$bericht .= "E-mailadres: " . $email . "\n";
$bericht .= "Interesse: " . $skills . "\n\n";
$bericht .= "Vraag:\n" . $vraag;

$config = require dirname(__DIR__) . '/data/smtp-config.php';
$mail = new PHPMailer(true);

try {
    // SMTP-instellingen
    $mail->isSMTP();
    $mail->Host = 'smtp-auth.mailprotect.be';
    $mail->SMTPAuth = true;

    $mail->Username = 'contact@brentverheyden.be';
    $mail->Password = $config['smtp_password'];

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Afzender en ontvanger
    $mail->setFrom('contact@brentverheyden.be', 'Portfolio Brent Verheyden');
    $mail->addAddress($ontvanger);
    $mail->addReplyTo($email, $naam);

    // Inhoud
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(false);
    $mail->Subject = $onderwerp;
    $mail->Body = $bericht;

    // Verzenden
    $mail->send();

    header("Location: contact.html?status=succes#contactformulier");
    exit;

    echo 'Bedankt! Je bericht werd verzonden.';

} catch (Exception $e) {
    error_log('Fout bij verzenden contactformulier: ' . $mail->ErrorInfo);

    http_response_code(500);
    echo 'Er ging iets mis bij het verzenden. Probeer het later opnieuw.';
}