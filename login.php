<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$serveur = "localhost";
$dbname = "gestions";
$utilisateur = "root";
$mot_de_passe = "";


try {
    
    $bdd = new PDO("mysql:host=$serveur;dbname=$dbname;charset=utf8", $utilisateur, $mot_de_passe);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    die('La connexion a échoué : ' . $e->getMessage());
}