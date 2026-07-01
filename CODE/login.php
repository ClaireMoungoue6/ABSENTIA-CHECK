<?php


$email = "";
$password = "";
$get = "";
$b = "";
$sql = "";
$ryi="";
//connexion a la base de donnees 
$nom_serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "";
$nom_bd = "etudiant";


$connexion = mysqli_connect($nom_serveur, $utilisateur, $mot_de_passe, $nom_bd);


if (isset($_POST['Login'])) {

$email=$_POST["Mail"];
$password=$_POST["pass"];

$sql = "SELECT * FROM `admin` WHERE email='$email' AND password='$password'";

$get = $connexion->query($sql);

if ($get->num_rows > 0) {
    echo "Connexion Reussie";
    header("location: /SCR/CODE/Dashboard.php");
    exit;

}

else{
    $ryi=2+3;
}

}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form in html and CSS | codehal</title>
    <link rel="stylesheet" href="/SCR/STYLE/Login.css">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landinds/line-awersome/line-awersome/1.3.0/css/line-awersome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-betal/dist/css/bootstrap">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="login Admin.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/solid.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/regular.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/brands.css">
</head>
<body> 
    <div class="wrapper" >
        <form action="" method="POST">
            <h1>Connexion</h1>
            <p style="display:flex;align-text:center; width: 100%; justify-content:center;color:red;font-size:1.1em;margin-bottom:10px;margin-top:20px"><?php
            if($ryi){
                echo " Vous n'avez pas de compte";
            }
        
      
            
            ?></p>
            <div class="input-box" style="display:flex; align-items:center;justiffy-content:center">
                <input type="Email" placeholder="Email" name="Mail"  required>
                <i class='bx bx-envelope' style="margin-right:20px;top:137px"></i>
            </div>
            <div class="input-box">
                <input type="Mot de passe" placeholder="Mot de passe" name="pass"  required>
                <i class='bx bx-lock-alt'style="margin-right:20px" ></i>
            </div>
           
            <div class="Se souvenir-Oublier" style="margin-bottom:20px">
            <label> <input type="checkbox"> Se souvenir de moi </label>
            <a style="margin-left:45px;text-decoration:none" href="#"> Mot de passe oublié ?</a>
            </div>
            <button type="submit"  name="Login"class="btn"> Connexion</button>

            <div class="register-link">
             <p> Pas encore de compte ? <a href="/SCR/code/Registration.php" style="color:blue;text-decoration:none"> S'inscrire </a> </p>
            </div>
        </form> 
    </div>
    
</body>
</html>