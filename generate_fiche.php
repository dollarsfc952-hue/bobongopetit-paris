<?php
require 'login.php'; // doit fournir $bdd (PDO)
require('fpdf/fpdf.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Méthode non autorisée.");
}

try {
    // --- Récupération et nettoyage des entrées ---
    $mat = trim($_POST['mat'] ?? ''); // matricule
    $date_debut = $_POST['periode_debut'] ?? null; // ex: 2025-11-01
    $date_fin   = $_POST['periode_fin']   ?? null; // ex: 2025-11-30
    $primes     = floatval($_POST['primes'] ?? 0);
    $autres     = floatval($_POST['autres'] ?? 0);

    if (!$mat || !$date_debut || !$date_fin) {
        throw new Exception("Paramètres manquants : matricule / periode_debut / periode_fin requis.");
    }

    $ts_debut = strtotime($date_debut);
    $ts_fin   = strtotime($date_fin);
    if ($ts_debut === false || $ts_fin === false || $ts_debut > $ts_fin) {
        throw new Exception("Période invalide.");
    }

    // --- Récupérer l'employé par matricule ---
    $stmt = $bdd->prepare("SELECT * FROM users WHERE mat = ?");
    $stmt->execute([$mat]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) throw new Exception("Employé introuvable pour le matricule $mat.");

    $nom_complet = trim(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? ''));
    $email = $user['email'] ?? null;
    if (!$email) throw new Exception("Email de l'employé introuvable.");

    // --- Récupérer les heures travaillées dans la période ---
    $stmtH = $bdd->prepare("SELECT SUM(total) AS heures_total FROM heures_mensuelles WHERE mat = ? AND date BETWEEN ? AND ?");
    $stmtH->execute([$mat, date('Y-m-d', $ts_debut), date('Y-m-d', $ts_fin)]);
    $rowH = $stmtH->fetch(PDO::FETCH_ASSOC);
    $heures_travaillees = floatval($rowH['heures_total'] ?? 0);

    // --- Déterminer le taux horaire ---
    $taux_horaire = null;
    if (!empty($user['taux_horaire'])) {
        $taux_horaire = floatval($user['taux_horaire']);
    } elseif (!empty($user['salaire'])) {
        $taux_horaire = floatval($user['salaire']) / 173.33; // norme 173,33 h/mois
    } else {
        throw new Exception("Impossible de déterminer le taux horaire (user.taux_horaire ou user.salaire requis).");
    }

    // --- Calcul heures normales et sup ---
    $jours_periode = ($ts_fin - $ts_debut) / 86400 + 1;
    $mois_equiv = $jours_periode / 30.4375;
    $heures_normales_period = 173.33 * $mois_equiv;

    $heures_sup = max(0, $heures_travaillees - $heures_normales_period);
    $heures_normales = max(0, $heures_travaillees - $heures_sup);

    // --- Calculs monétaires ---
    $salaire_base = round($heures_normales * $taux_horaire, 0);
    $montant_heures_sup = round($heures_sup * $taux_horaire * 1.5, 0);
    $brut = $salaire_base + $montant_heures_sup + $primes + $autres;

    $base_cnps = min($brut, 750000);
    $cnps = round($base_cnps * 0.042, 0);
    $cfc = round($brut * 0.01, 0);

    $base_irpp_annuel = ($brut - $cnps) * 12;
    if ($base_irpp_annuel <= 2000000)
        $irpp_annuel = $base_irpp_annuel * 0.11;
    elseif ($base_irpp_annuel <= 3000000)
        $irpp_annuel = 2000000 * 0.11 + ($base_irpp_annuel - 2000000) * 0.165;
    elseif ($base_irpp_annuel <= 5000000)
        $irpp_annuel = 2000000 * 0.11 + 1000000 * 0.165 + ($base_irpp_annuel - 3000000) * 0.275;
    else
        $irpp_annuel = 2000000 * 0.11 + 1000000 * 0.165 + 2000000 * 0.275 + ($base_irpp_annuel - 5000000) * 0.385;
    $irpp = round($irpp_annuel / 12, 0);

    $net = round($brut - ($cnps + $cfc + $irpp), 0);

    // --- Génération PDF ---
    $pdf = new FPDF('P','mm','A4');
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(120,7,"FIRST STEP DISTRIBUTION SARL",0,0,'L');
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(70,7,"BULLETIN DE PAIE",0,1,'C');
    $pdf->Ln(3);

    $pdf->SetFont('Arial','',9);
    $pdf->MultiCell(95,5,"DOUALA BONAMER\nMWENDA\n7003 DOUALA 4\nSIRET: 356010Z73\nAPENAF\nConvention Collective Nationale du Commerce",0,'L');

    $pdf->SetXY(110,20);
    $pdf->MultiCell(90,5,"Période du: ".date("d/m/Y", $ts_debut)." au ".date("d/m/Y", $ts_fin)."\nPaiement le ".date("d/m/Y")."\npar Virement\n\nM. $nom_complet\nSIC FIRST STEP DISTRIBUTION\nDOUALA BONAMER\n7003 DOUALA 4",0,'L');

    $pdf->Ln(12);

    $pdf->SetFont('Arial','B',12);
    $pdf->SetFillColor(220,220,220);
    $pdf->Cell(95,8,'Gains',1,0,'C',true);
    $pdf->Cell(95,8,'Montants (FCFA)',1,1,'C',true);

    $pdf->SetFont('Arial','',11);
    $pdf->Cell(95,8,'Salaire (heures normales) — '.number_format($heures_normales,2).' h',1);
    $pdf->Cell(95,8,number_format($salaire_base,0,',',' '),1,1,'R');

    $pdf->Cell(95,8,'Heures supplementaires — '.number_format($heures_sup,2).' h (x1.5)',1);
    $pdf->Cell(95,8,number_format($montant_heures_sup,0,',',' '),1,1,'R');

    $pdf->Cell(95,8,'Primes',1);
    $pdf->Cell(95,8,number_format($primes,0,',',' '),1,1,'R');

    $pdf->Cell(95,8,'Autres gains',1);
    $pdf->Cell(95,8,number_format($autres,0,',',' '),1,1,'R');

    $pdf->SetFont('Arial','B',11);
    $pdf->Cell(95,8,'Salaire brut',1);
    $pdf->Cell(95,8,number_format($brut,0,',',' '),1,1,'R');

    $pdf->Ln(6);

    $pdf->SetFont('Arial','B',12);
    $pdf->SetFillColor(220,220,220);
    $pdf->Cell(95,8,'Retenues',1,0,'C',true);
    $pdf->Cell(95,8,'Montants (FCFA)',1,1,'C',true);

    $pdf->SetFont('Arial','',11);
    $pdf->Cell(95,8,'CNPS (4.2%)',1);
    $pdf->Cell(95,8,number_format($cnps,0,',',' '),1,1,'R');

    $pdf->Cell(95,8,'CFC (1%)',1);
    $pdf->Cell(95,8,number_format($cfc,0,',',' '),1,1,'R');

    $pdf->Cell(95,8,'IRPP',1);
    $pdf->Cell(95,8,number_format($irpp,0,',',' '),1,1,'R');

    $pdf->Ln(6);

    $pdf->SetFont('Arial','B',14);
    $pdf->SetFillColor(200,200,200);
    $pdf->Cell(95,12,'Net à payer',1,0,'C',true);
    $pdf->Cell(95,12,number_format($net,0,',',' '),1,1,'R',true);

    $pdf->Ln(12);
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(95,8,'Signature employeur',0,0,'C');
    $pdf->Cell(95,8,'Signature employé',0,1,'C');

    // --- Sauvegarde PDF ---
    $baseDir = __DIR__ . "/uploads/paie/";
    $nom_dossier = preg_replace('/[^A-Za-z0-9_\-]/', '_', ($user['nom'] ?? 'user')."_".($user['prenom'] ?? ''));
    $dossier = $baseDir . $nom_dossier . "/";
    if (!is_dir($dossier)) mkdir($dossier, 0777, true);

    $filename = "Fiche_de_Paie_".preg_replace('/\s+/', '_', $nom_complet)."_".date("Ym", $ts_fin).".pdf";
    $chemin = $dossier . $filename;

    $pdf->Output('F', $chemin);

    // --- Insertion en base ---
    $insert = $bdd->prepare("INSERT INTO fiches_paie 
        (mat, periode_debut, periode_fin, salaire_base, primes, heures_sup, autres_gains, brut, cnps, cfc, irpp, net, chemin_pdf)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insert->execute([
        $mat,
        date('Y-m-d', $ts_debut),
        date('Y-m-d', $ts_fin),
        $salaire_base,
        $primes,
        $heures_sup,
        $autres,
        $brut,
        $cnps,
        $cfc,
        $irpp,
        $net,
        $nom_dossier . '/' . $filename
    ]);

    // --- Envoi mail ---
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dollarsjunior499@gmail.com';
        $mailPass = getenv('MAIL_PASS') ?: 'dioyhxnxvpufubnr';
        $mail->Password = $mailPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('dollarsjunior499@gmail.com', 'Service Paie');
        $mail->addAddress($email, $nom_complet);
        $mail->isHTML(true);
        $mail->Subject = "Votre bulletin de paie - $nom_complet";
        $mail->Body = "
            <p>Bonjour <b>{$nom_complet}</b>,</p>
            <p>Veuillez trouver ci-joint votre bulletin de paie pour la période du 
            <b>" . date("d/m/Y", $ts_debut) . "</b> au <b>" . date("d/m/Y", $ts_fin) . "</b>.</p>
            <p>Net à payer : <b>" . number_format($net,0,',',' ') . " FCFA</b></p>
            <p>Cordialement,<br><b>Service Paie</b><br>ACADEMIC CORPORATION SARL</p>";

        $mail->addAttachment($chemin);
        $mail->send();

        header('Location: fiche_paie.php');
        exit;
    } catch (Exception $eMail) {
        echo "Fiche générée et enregistrée, mais erreur envoi mail : " . $mail->ErrorInfo;
    }

} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
