<?php

$fn="";
$name="";
$mail = "";
$phone="";
$pass= "";
$cpass="";
$get = "";
$b = "";
$sql = "";
$r="";
$yi="";
//connexion a la base de donnees 
$nom_serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "";
$nom_bd = "etudiant";


$connexion = mysqli_connect($nom_serveur, $utilisateur, $mot_de_passe, $nom_bd);


if (isset($_POST['Sinscrir'])) {

$fn=$_POST["Nm"];
$name=$_POST["nom"];
$mail=$_POST["mail"];
$phone=$_POST["phone"];
$pass=$_POST["pass"];
$cpass=$_POST["cpass"];


$sql = "SELECT * FROM admin WHERE email='$mail' OR numero=$phone";

$get = $connexion->query($sql);
if ($get->num_rows > 0) {
    $r=1+3;
   
} else{

    if ($pass!=$cpass){
        $yi=2+3;

    }
    else{

        $insert = "INSERT INTO `admin`(`nom`, `Username`, `email`, `numero`, `password`) VALUES ('$fn','$name','$mail',$phone,'$pass')";
        $ex=$connexion->query($insert);
        if($ex){
            header("location: Dashboard.php");
            exit;
        
            echo "bienvenue";
    }

    
}
}

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form in html and CSS | codehal</title>
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landinds/line-awersome/line-awersome/1.3.0/css/line-awersome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-betal/dist/css/bootstrap">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        
    <link rel="stylesheet" href="/scr/STYLE/Registration.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/solid.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/regular.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/brands.css">
</head>
</head>
<body>
    
    <div class="wrapper">
        <form action="" method="POST">
            <h1>Inscription</h1>
            <p style="display:flex;align-text:center; width: 100%; justify-content:center;color:red;font-size:1.3em;margin-bottom:10px"><?php
            if($r){
                echo" l'utilisateur existe deja! ";
            }
            if($yi){
                echo" les mots de passe ne concordent pas !";
            }
      
            
            ?></p>
            <div class="input-box">
               <div class="input-field">
               <input type="text" placeholder="Nom et Prenom" name="Nm" required> 
               <i class='bx bx-user-circle' style="margin-left:10px;top:15px"></i>
               </div>
               <div class="input-field">
                <input type="text" placeholder="Nom d'utilisateur"name="Nom" required> 
                <i class='bx bx-user-circle' style="margin-left:10px;top:15px"></i>
                </div>
            </div>
            <div class="input-box">
                <div class="input-field">
                <input type="email" placeholder="Email"  name="mail"required> 
                <i class='bx bx-envelope' style="margin-left:10px;top:15px" ></i>
                </div>

                <div class="input-field">
                <input type="Telephone" placeholder="Telephone" name="phone" required>
                <i class='bx bx-phone 'style="margin-left:10px;top:15px" ></i> 
                </div>                
            </div>
               
            <div class="input-box">
                <div class="input-field">
                <input type="Mot de passe" placeholder="Mot de passe "name="pass" required> 
                <i class='bx bx-lock-alt' style="margin-left:10px;top:15px" ></i>
                </div>
                <div class="input-field">
                 <input type="mot de passe" placeholder="Confirme le mot de passe" name="cpass" required> 
                 <i class='bx bx-lock-alt' style="margin-left:10px;top:15px" ></i>
                 </div>
             </div>
            <label><input type="checkbox"> Je declare ici que les informations fournies ci-dessous sont veridiques et correctes
            </label>

            <button type="submit" class="btn" name="S'inscrire"> S'inscrire</button>
        </form>

        <div class="Sinscrirlink">
             <p> Vous posseder deja un compte? <a href="/SCR/index.php" style="margin-left:10px">Se connecter </a> </p>
            </div>
    </div>
</body>
</html>