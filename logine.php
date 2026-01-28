<?php
include 'login.php';

if (isset($_POST['valide'])) {
    
    if (!empty($_POST['mat']) && !empty($_POST['mdp'])) {

        $matric = htmlspecialchars($_POST['mat']);
        $password_hash = htmlspecialchars($_POST['mdp']); 
        
         $checkIfUsersExist = $bdd->prepare('SELECT * FROM adminer WHERE mat = ?');
         $checkIfUsersExist->execute(array( $matric));

         if($checkIfUsersExist->rowcount() > 0){

                $usersInfos = $checkIfUsersExist->fetch();
                if(password_verify($password_hash, $usersInfos['mdp'])){

                    $_SESSION['auth'] = true;
                    $_SESSION['pseudo'] = $usersInfos['pseudo'];
                    $_SESSION['mat'] = $usersInfos['mat'];
                    $_SESSION['nom'] = $usersInfos['nom'];
                    $_SESSION['prenom'] = $usersInfos['prenom'];
                    $_SESSION['email'] = $usersInfos['email'];
                    $_SESSION['tele'] = $usersInfos['tele'];
                    $_SESSION['domi'] = $usersInfos['domi'];
                    $_SESSION['dat'] = $usersInfos['dat'];
                    $_SESSION['poste'] = $usersInfos['poste'];
                    $_SESSION['mdp'] = $usersInfos['mdp'];

                    header("Location: dashboard.php");
                                                       
                }else{
                      $errorMsg ="Votre mot de passe est incorrect";
                       echo "<script>alert('{$errorMsg}');</script>";
                }
         }else{
             $errorMg ="Votre matricule est incorrect";
              echo "<script>alert('{$errorMg}');</script>";
         }

    }else{
        $errorMsg = "Veuillez remplir les champs";
    }
}

?>


