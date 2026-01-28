<?php
include __DIR__ . '/phpqrcode/qrlib.php';
include 'login.php';

$errorMsg = "";
$successMsg = "";

if (isset($_POST['validate'])) {
    if (
        !empty($_POST['mat']) && !empty($_POST['nom']) && !empty($_POST['prenom']) &&
        !empty($_POST['email']) && !empty($_POST['tele']) && !empty($_POST['domi']) &&
        !empty($_POST['dat']) && !empty($_POST['poste']) && !empty($_POST['mdp']) &&
        isset($_FILES['photo']) && $_FILES['photo']['error'] == 0
    ) {

        $matric = htmlspecialchars($_POST['mat']);
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $tel = htmlspecialchars($_POST['tele']);
        $dom = htmlspecialchars($_POST['domi']);
        $date = htmlspecialchars($_POST['dat']);
        $poste = htmlspecialchars($_POST['poste']);
        $password_hash = password_hash($_POST['mdp'], PASSWORD_DEFAULT);

        // Générer nom unique pour la photo
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'png', 'jpeg', 'gif', 'heic'];

        if (!in_array($ext, $allowedTypes)) {
            $errorMsg = "Format image non autorisé.";
        } elseif ($_FILES['photo']['size'] > 5000000) {
            $errorMsg = "Fichier trop volumineux (max 5 Mo).";
        } else {
            $photo_name = uniqid('emp_', true) . '.' . $ext;
            $photo_dir1 = 'photos/';
            $photo_dir2 = '../photos/';
            if (!file_exists($photo_dir1)) mkdir($photo_dir1, 0777, true);
            if (!file_exists($photo_dir2)) mkdir($photo_dir2, 0777, true);

            $photo_file1 = $photo_dir1 . $photo_name;
            $photo_file2 = $photo_dir2 . $photo_name;

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $photo_file1)) {
                copy($photo_file1, $photo_file2);

                // Vérifier utilisateur
                $stmt = $bdd->prepare("SELECT COUNT(*) FROM users WHERE mat = ?");
                $stmt->execute([$matric]);
                if ($stmt->fetchColumn() > 0) {
                    $errorMsg = "Cet utilisateur existe déjà.";
                } else {
                    // Générer QR Code
                    $qr_code_dir = 'qrcodes/';
                    if (!file_exists($qr_code_dir)) mkdir($qr_code_dir, 0777, true);

                    $qr_code_file = $qr_code_dir . $matric . '.png';
                    $qr_code_data = json_encode([
                        'matric' => $matric,
                        'nom' => $nom,
                        'prenom' => $prenom,
                        'poste' => $poste
                    ], JSON_UNESCAPED_UNICODE);
                    
                    $qr_code_file = $qr_code_dir . $matric . '.png';
                    QRcode::png($qr_code_data, $qr_code_file, QR_ECLEVEL_L, 10);

                    // Enregistrer en DB
                    $insertUser = $bdd->prepare("INSERT INTO users(mat, nom, prenom, email, tele, domi, dat, poste, mdp, qr_code_path, photo_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $insertUser->execute([$matric, $nom, $prenom, $email, $tel, $dom, $date, $poste, $password_hash, $qr_code_file, $photo_file1]);

                    $successMsg = "Inscription réussie ! QR code et photo enregistrés.";
                }
            } else {
                $errorMsg = "Erreur lors de l'upload.";
            }
        }
    } else {
        $errorMsg = "Veuillez remplir tous les champs.";
    }
}
?>
