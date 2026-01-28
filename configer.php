<?php
include 'login.php';

if (isset($_POST['validate'])) {

    if (!empty($_POST['pseudo']) && !empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['dat']) && !empty($_POST['mdp']) && !empty($_FILES['photo']['name'])) {

        $pseudo = htmlspecialchars($_POST['pseudo']);
        $matric = htmlspecialchars($_POST['mat']);
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $tel = htmlspecialchars($_POST['tele']);
        $dom = htmlspecialchars($_POST['domi']);
        $date = htmlspecialchars($_POST['dat']);
        $password_hash = password_hash($_POST['mdp'], PASSWORD_DEFAULT);

        $photo = $_FILES['photo'];
        $allowed_ext = ['jpg','jpeg','png','gif'];
        $max_size = 2*1024*1024; 

        $file_name = $photo['name'];
        $file_tmp = $photo['tmp_name'];
        $file_size = $photo['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_ext)) {
            $errorMsg = "Format de photo non autorisé. Extensions autorisées : jpg, jpeg, png, gif.";
        } elseif ($file_size > $max_size) {
            $errorMsg = "La photo est trop volumineuse. Taille maximale : 2 Mo.";
        } else {

            $stmt = $bdd->prepare("SELECT * FROM adminer WHERE mat = ?");
            $stmt->execute([$matric]);
            $checkUser = $stmt->fetchColumn();

            if ($checkUser > 0) {
                $errorMsg = "Cet utilisateur est déjà inscrit.";
            } else {

                $upload_dir = "img/";
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $new_file_name = uniqid('user_') . '.' . $file_ext;
                move_uploaded_file($file_tmp, $upload_dir . $new_file_name);

                $insertUser = $bdd->prepare("INSERT INTO adminer(pseudo, mat, nom, prenom, email, tele, domi, dat, mdp, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insertUser->execute([$pseudo,$matric,$nom,$prenom,$email,$tel,$dom,$date,$password_hash,$new_file_name]);

                $successMsg = "Inscription réussie !";
                header("Location: connexion.php");
                exit;
            }
        }
    } else {
        $errorMsg = "Veuillez compléter tous les champs et choisir une photo.";
    }
}
?>
