<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './vendor/autoload.php'; 
include 'login.php'; 

$heureLimite = "08:30:00";
$heureActuelle = date("H:i:s");

$absents = [];
$resultats = [];

if ($heureActuelle > $heureLimite) {
    $sql = "SELECT e.id, e.nom, e.email 
            FROM users e
            LEFT JOIN pointages p 
            ON e.id = p.mat AND DATE(p.date_jour) = CURDATE()
            WHERE p.id IS NULL";
    $stmt = $bdd->prepare($sql);
    $stmt->execute();
    $absents = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($absents as $emp) {
        $resultats[] = envoyerMailAbsent($emp['email'], $emp['nom']);
    }
}

function envoyerMailAbsent($email, $nom)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dollarsjunior499@gmail.com ';
        $mail->Password = 'dioyhxnxvpufubnr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('dollarsjunior499@gmail.com', 'Service RH');
        $mail->addAddress($email, $nom);

        $mail->isHTML(true);
        $mail->Subject = "Absence constatee";
        $mail->Body = "
                Bonjour <b>$nom</b>,<br><br>
                Nous avons remarqué que votre arrivée au bureau n’a pas encore été enregistrée à l’heure prévue (<b>08h30</b>).<br><br>
                Afin d’assurer le bon déroulement des activités de l’équipe, nous vous invitons à <b>justifier votre retard ou absence</b> auprès du service des Ressources Humaines.<br><br>
                Votre ponctualité est essentielle au bon fonctionnement de l’entreprise et à la réussite collective.<br><br>
                Merci de votre compréhension et collaboration.<br><br>
                <i>Service Ressources Humaines</i>";

        $mail->send();
        return ["status" => "success", "message" => "Email envoyé à $nom ($email)"];
    } catch (Exception $e) {
        return ["status" => "error", "message" => "Erreur lors de l'envoi à $email : {$mail->ErrorInfo}"];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Absences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">🚨 Rapport des absences - <?php echo date("d/m/Y"); ?></h4>
            </div>
            <div class="card-body">
                <?php if (empty($absents)): ?>
                    <div class="alert alert-success">✅ Aucun employé absent ce matin.</div>
                <?php else: ?>
                    <h5 class="mb-3">Liste des employés absents :</h5>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($absents as $emp): ?>
                                <tr>
                                    <td><?= $emp['id'] ?></td>
                                    <td><?= htmlspecialchars($emp['nom']) ?></td>
                                    <td><?= htmlspecialchars($emp['email']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <?php if (!empty($resultats)): ?>
                    <h5 class="mt-4">📧 Résultats de l'envoi des emails :</h5>
                    <?php foreach ($resultats as $res): ?>
                        <div class="alert alert-<?php echo $res['status'] == 'success' ? 'success' : 'danger'; ?>">
                            <?= $res['message'] ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>