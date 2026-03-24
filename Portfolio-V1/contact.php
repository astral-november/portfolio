<?php
// Simple mail handler — configure before use

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'Méthode non autorisée';
  exit;
}

function clean($s) {
  return trim(filter_var($s, FILTER_SANITIZE_STRING));
}

$name = clean($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$message = clean($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
  http_response_code(400);
  echo 'Champs invalides.';
  exit;
}

// Configure destination
$to = 'maxime.bellavoine@outlook.fr';
$subject = 'Nouveau message portfolio';
$body = "Nom: $name\nEmail: $email\n\nMessage:\n$message\n";
$headers = "From: no-reply@votre-domaine.fr\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
  echo 'Message envoyé. Merci !';
} else {
  http_response_code(500);
  echo 'Erreur d’envoi. Merci de réessayer plus tard.';
}
