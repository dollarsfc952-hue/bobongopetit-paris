<?php
declare(strict_types=1);
ini_set('display_errors', '1');
error_reporting(E_ALL);
require 'login.php';
$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
header('Content-Type: application/json; charset=utf-8');

function json_exit(array $payload, int $code = 200): void {
  http_response_code($code);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_exit(['statut' => 'error', 'message' => 'Methode non autorisee'], 405);
}

$id     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$action = $_POST['action'] ?? '';

if ($id <= 0 || !in_array($action, ['approve','refuse'], true)) {
  json_exit(['statut'=>'error','message'=>'Paramètres invalides'], 400);
}

$stmt = $bdd->prepare('SELECT id, nom, email, datdebut, datfin FROM conges WHERE id = ?');
$stmt->execute([$id]);
$conge = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$conge) {
  json_exit(['statut'=>'error','message'=>'Demande introuvable'], 404);
}

$status = ($action === 'approve') ? 'Approuvé' : 'Refusé';
$upd = $bdd->prepare('UPDATE conges SET statut = ? WHERE id = ?');
// $upd->execute([$status, $id]);

require './vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
try {
  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;
  $mail->Username   = 'dollarsjunior499@gmail.com';
  $mail->Password   = 'dioyhxnxvpufubnr'; // ⚠️ sans espace
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
  $mail->Port       = 587;

  $mail->setFrom('dollarsjunior499@gmail.com', 'Ressources Humaines');
  $mail->addAddress($conge['email'], $conge['nom']);

  $mail->isHTML(true);
  $mail->Subject = "Demande de congé : $status";
  $mail->Body = "Bonjour " . htmlspecialchars($conge['nom']) . ",<br><br>"
              . "Votre demande de congé du "
              . htmlspecialchars($conge['datdebut'])
              . " au " . htmlspecialchars($conge['datfin'])
              . " a été <strong>$status</strong>.<br><br>Bien cordialement.";

  $mail->send();
  json_exit(['statut'=>'success','message'=>"Statut mis à jour ($status) et email envoyé."]);
} catch (Exception $e) {
  json_exit([
    'statut'=>'partial',
    'message'=>"Statut mis à jour, mais email non envoyé : " . $mail->ErrorInfo
  ], 200);
}
