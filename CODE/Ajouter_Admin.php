<?php
    include("connexion.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form in html and CSS | codehal</title>
    <link rel="stylesheet" href="Ajouter_Admin.css">
</head>

<body>
    <nav class="navbar">
        <div class="aj">
            <a href="#" class="Logo">Ajouter Administrateur</a>
        </div>

        <div class="navlinks">
            <form method="post">

                <h3> Nom :</h3>
                <div class="input-box">
                    <input type="text" placeholder=" Nom Admin" name="nom" required>
                </div>

                <h3>Prenom :</h3>
                <div class="input-box">
                    <input type="Test" placeholder="Prenom Admin" name="prenom" required>
                </div>
                <h3>Mot_de_passe</h3>
                <div class="input-box">
                <input type="text" placeholder=" Entrer votre mot_de_passe " name="mot_de_passe" required>
                </div>

                <h3> Email :</h3>
                <div class="input-box">
                    <div class="input-field">
                        <input type="email" placeholder="Email" name="email" required>
                    </div>

                    <h3>Telephone :</h3>
                    <div class="input-box">
                        <input type="text" placeholder=" Numero de telephone " name="phone" required>
                    </div>
                    <div class="btn">
                        <input type="submit" id="green" name="add" value="Ajouter">
                        <a href="Dashboard.php" id="red">Annuler</a>
                    </div>

                    <?php
        if(isset($_POST["add"])){
            if(isset($_POST["nom"],$_POST["prenom"], $_POST["mot_de_passe"], $_POST["email"])){
                if(!empty($_POST["nom"]) AND !empty($_POST["prenom"]) AND !empty($_POST["mot_de_passe"])  AND !empty($_POST["email"]) AND !empty($_POST["phone"])){
                    $nom = htmlspecialchars($_POST["nom"]);
                    $prenom = htmlspecialchars($_POST["prenom"]);
                    $mot_de_passe = htmlspecialchars($_POST["mot_de_passe"]);
                    $email = htmlspecialchars($_POST["email"]);
                    $phone = htmlspecialchars($_POST["phone"]);
                   
                    $checkifuseralreadyexists = $bdd->prepare("SELECT * FROM administrateur WHERE nom = ? AND prenom = ? AND mot_de_passe = ?  AND email = ? AND telephone = ? ");
                    $checkifuseralreadyexists->execute(array($nom, $prenom, $mot_de_passe, $phone, $email));

                    if($checkifuseralreadyexists->rowCount() == 0){
                        $addadmin = $bdd->prepare("INSERT INTO admin(nom, prenom, mot_de_passe, email, phone, created_at) VALUES(?, ?, ?, ?, ?, ?, CURDATE())");
                        $addadmin->execute(array($nom, $prenom, $email, $phone, $mot_de_passe));
                        echo "ok";
                    }else{
                        echo "Cet administrateur existe deja";;
                    }
                }
            }
        }
    ?>
            </form>


        </div>

    </nav>
</body>

</html>