<?php

//connexion a la base de donnees 
$nom_serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "";
$nom_bd = "etudiant";


$connexion = mysqli_connect($nom_serveur, $utilisateur, $mot_de_passe, $nom_bd);

$nom ="";
$prenom ="";
$sexe ="";
$lieu ="";
$age ="";
$email ="";
$phone ="";
$ecole ="";
$niveau ="";
$filiere ="";

    
if ($_SERVER['REQUEST_METHOD'] == 'GET') {

    if (!isset($_GET["matricule"])) {
        header("location: /immojeune/admin/logement.php");
        exit;
    }

    
    $id = $_GET["matricule"];
    $sql = "DELETE FROM `etudiant` WHERE matricule=$id;";
    $ri=$connexion->query($sql);

    if($ri){
        header("location: /SCR/CODE/etudiants.php");
        exit;
    
    }

    }
?>