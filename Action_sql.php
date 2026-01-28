<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$serveur = "sql103.infinityfree";
$dbname = "if0_39895750_gestion";
$utilisateur = "if0_39895750";
$mot_de_passe = "bmEUUsSC1k";

try {
    $bdd = new PDO("mysql:host=$serveur;dbname=$dbname;charset=utf8", $utilisateur, $mot_de_passe);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('La connexion a échoué : ' . $e->getMessage());
}

/* =============================
   TRAITEMENT DU LOGIN
   ============================= */
if (isset($_POST['email'], $_POST['password']) && !isset($_POST['send'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    $stmt = $bdd->prepare("SELECT * FROM etudiants WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if ($user['password'] === $password) { // ⚠️ Utiliser password_verify si mot de passe hashé
            $_SESSION['mat'] = $user['mat'];
            $_SESSION['nom'] = $user['nom'];
            header("Location: forum.php");
            exit;
        } else {
            echo "<script>alert('Mot de passe incorrect');</script>";
        }
    } else {
        echo "<script>alert('Utilisateur introuvable');</script>";
    }
}

/* =============================
   ENVOI MESSAGE + FICHIER
   ============================= */
if (isset($_POST['send'])) {

    if (!isset($_SESSION['mat'], $_SESSION['nom'])) {
        echo "<script>alert('Vous devez être connecté pour poster !');window.location.href='connexion.php';</script>";
        exit;
    }

 

        $contenu = htmlspecialchars(trim($_POST['contenu']));
        $mat = $_SESSION['mat'];
        $nom = $_SESSION['nom'];
         date_default_timezone_set('Africa/Douala');
        $date = date('Y-m-d H:i:s'); // Format SQL standard

        $fichierData = null;
        $filename = null;
        $mimetype = null;

        if (!empty($_FILES['fichier']['tmp_name'])) {
            $fichierData = gzcompress(file_get_contents($_FILES['fichier']['tmp_name']), 9);
            $filename = $_FILES['fichier']['name'];
            $mimetype = $_FILES['fichier']['type'];
        }

        // Insertion dans la base
        $stmt = $bdd->prepare("INSERT INTO forum (mat, nom, contenu, fichier, filename, mimetype, date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$mat, $nom, $contenu, $fichierData, $filename, $mimetype, $date]);

        header('Location: forum.php');
        exit;
}
?>
