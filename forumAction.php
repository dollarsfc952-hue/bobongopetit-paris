<?php
include 'Action_sql.php';
$mat=$_SESSION['mat'];
$dates=date('y/m/d');
$mat=$_SESSION['mat'];
$act= $_SESSION['nom'];
$stmt = $bdd ->prepare('SELECT * FROM forum');
$stmt->execute();

