<?php
    include("connexion.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form in html and CSS | codehal</title>
    <link rel="stylesheet" href="/SCR/STYLE/Ajouter Etudiant.css">
</head>

<body>
    <nav class="navbar">
        <div class="aj">
            <a href="#" class="Logo">+Ajouter Etudiant</a>
        </div>

        <div class="navlinks">
            <form method="post">

                <h3> Nom :</h3>
                <div class="input-box">
                    <input type="text" placeholder=" Nom Etudiant" name="nom" required>
                </div>

                <h3>Prenom :</h3>
                <div class="input-box">
                    <input type="Test" placeholder="Prenom Etudiant" name="prenom" required>
                </div>
                <h3>Sexe:</h3>
                <div class="input-box">
                    <select name="sexe" id="choix">
                        <option value="masculin">Masculin</option>
                        <option value="feminin">Feminin</option>
                    </select>
                </div>

                <h3>Age :</h3>
                <div class="input-box">
                    <input type="text" placeholder=" Age etudiant " name="age" required>
                </div>

                <h3>Lieu de Naissance :</h3>
                <div class="input-box">
                    <input type="text" placeholder="  " name="lieu" required>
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


                    <h3>Ecole :</h3>
                    <div class="input-box">
                        <select name="ecole" id="choix">
                            <option value="3il">3iL</option>
                            <option value="ti">TI</option>
                            <option value="gl">GENIE LOGICIEL (GL)</option>
                            <option value="pisti">PISTI</option>
                            <option value="sigma">SIGMA</option>
                        </select>
                    </div>

                    <h3>Niveau :</h3>
                    <div class="input-box">
                        <select name="niveau" id="choix">
                            <option value="1">Niveau 1</option>
                            <option value="2">Niveau 2</option>
                            <option value="3">Niveau 3</option>
                            <option value="4">Niveau 4</option>
                            <option value="5">Niveau 5</option>
                        </select>
                    </div>

                    <h3> Filière :</h3>
                    <div class="input-box">
                        <input type="text" placeholder="" name="filiere" required>
                    </div>

                    <div class="btn">
                        <input type="submit" id="green" name="add" value="Ajouter">
                        <a href="Dashboard.php" id="red">Annuler</a>
                    </div>

                    <?php
        if(isset($_POST["add"])){
            if(isset($_POST["nom"],$_POST["prenom"], $_POST["sexe"], $_POST["age"], $_POST["lieu"], $_POST["email"], $_POST["ecole"], $_POST["niveau"], $_POST["filiere"])){
                if(!empty($_POST["nom"]) AND !empty($_POST["prenom"]) AND !empty($_POST["sexe"]) AND !empty($_POST["age"]) AND !empty($_POST["lieu"]) AND !empty($_POST["email"]) AND !empty($_POST["phone"]) AND !empty($_POST["ecole"]) AND !empty($_POST["niveau"]) AND !empty($_POST["filiere"])){
                    $nom = htmlspecialchars($_POST["nom"]);
                    $prenom = htmlspecialchars($_POST["prenom"]);
                    $sexe = htmlspecialchars($_POST["sexe"]);
                    $lieu = htmlspecialchars($_POST["lieu"]);
                    $age = htmlspecialchars($_POST["age"]);
                    $email = htmlspecialchars($_POST["email"]);
                    $phone = htmlspecialchars($_POST["phone"]);
                    $ecole = htmlspecialchars($_POST["ecole"]);
                    $niveau = htmlspecialchars($_POST["niveau"]);
                    $filiere = htmlspecialchars($_POST["filiere"]);

                    $checkifuseralreadyexists = $bdd->prepare("SELECT * FROM etudiant WHERE nom = ? AND prenom = ? AND sexe = ? AND lieunaissance = ? AND age = ? AND email = ? AND telephone = ? AND filiere = ? AND ecole = ? AND niveau = ?");
                    $checkifuseralreadyexists->execute(array($nom, $prenom, $sexe, $lieu, $age, $email, $phone, $filiere, $ecole, $niveau));

                    if($checkifuseralreadyexists->rowCount() == 0){
                        $addstudent = $bdd->prepare("INSERT INTO etudiant(nom, prenom, sexe, age, lieunaissance, email, telephone, ecole, niveau,  filiere, created_at) VALUES(?, ?, ?, ?, ?, ? ,?, ?, ?, ?, CURDATE())");
                        $addstudent->execute(array($nom, $prenom, $sexe, $age, $lieu, $email, $phone, $ecole, $niveau, $filiere));
                        echo "ok";
                    }else{
                        echo "Cet eleve existe deja";;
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