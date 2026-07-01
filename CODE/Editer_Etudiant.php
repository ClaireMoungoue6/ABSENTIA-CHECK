<?php
    include("connexion.php");

    $update="";
    $re="";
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
    $sql = "SELECT * FROM `etudiant` WHERE matricule=$id;";
    $ri=$connexion->query($sql);
    $ab=$ri->fetch_assoc();


    $nom =$ab["nom"];
    $prenom = $ab["prenom"];
    $sexe = $ab["sexe"];
    $lieu = $ab["lieunaissance"];
    $age =$ab["age"];
    $email = $ab["email"];
    $phone = $ab["telephone"];
    $ecole = $ab["ecole"];
    $niveau = $ab["niveau"];
    $filiere = $ab["filiere"];
}else{

    $id = $_GET["matricule"];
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



    $update="UPDATE `etudiant` SET `nom`='$nom',`prenom`='$prenom',`sexe`='$sexe',`age`=$age,`lieunaissance`='$lieu',`email`='$email',`telephone`='$phone',`ecole`='$ecole',`niveau`='$niveau',`filiere`='$filiere' WHERE `matricule`=$id ";
    $re=$connexion->query($update);                
    
    if($re){
        header("location: /SCR/CODE/etudiants.php");
        exit;
    
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form in html and CSS | codehal</title>
    <link rel="stylesheet" href="/SCR/STYLE/Editer_Etudiant.css">
</head>

<body>
    <nav class="navbar">
        <div class="aj">
            <a href="#" class="Logo">Modifier un Etudiant</a>
        </div>

        <div class="navlinks">
            <form method="post">

                <h3> Nom :</h3>
                <div class="input-box">
                    <input type="text" placeholder=" Nom Etudiant" name="nom" value="<?php echo $nom ?>" required>
                </div>

                <h3>Prenom :</h3>
                <div class="input-box">
                    <input type="Test" placeholder="Prenom Etudiant" name="prenom" value="<?php echo $prenom ?>" required>
                </div>
                <h3>Sexe:</h3>
                <div class="input-box">
                    <select name="sexe" id="choix" value="<?php echo $sexe?>">
                        <option value="masculin">Masculin</option>
                        <option value="feminin">Feminin</option>
                    </select>
                </div>

                <h3>Age :</h3>
                <div class="input-box">
                    <input type="text" placeholder=" Age etudiant " name="age" value="<?php echo $age?>" required>
                </div>

                <h3>Lieu de Naissance :</h3>
                <div class="input-box">
                    <input type="text" placeholder="  " name="lieu" value="<?php echo $lieu ?>" required>
                </div>

                <h3> Email :</h3>
                <div class="input-box">
                    <div class="input-field">
                        <input type="email" placeholder="Email" name="email" value="<?php echo $email ?>" required>
                    </div>

                    <h3>Telephone :</h3>
                    <div class="input-box">
                        <input type="text" placeholder=" Numero de telephone " name="phone" value="<?php echo $phone ?>" required>
                    </div>


                    <h3>Ecole :</h3>
                    <div class="input-box">
                        <select name="ecole" id="choix" value="<?php echo $ecole ?>">
                            <option value="3il">3iL</option>
                            <option value="ti">TI</option>
                            <option value="gl">GENIE LOGICIEL (GL)</option>
                            <option value="pisti">PISTI</option>
                            <option value="sigma">SIGMA</option>
                        </select>
                    </div>

                    <h3>Niveau :</h3>
                    <div class="input-box">
                        <select name="niveau" id="choix" value="<?php echo $niveau ?>">
                            <option value="1">Niveau 1</option>
                            <option value="2">Niveau 2</option>
                            <option value="3">Niveau 3</option>
                            <option value="4">Niveau 4</option>
                            <option value="5">Niveau 5</option>
                        </select>
                    </div>

                    <h3> Filière :</h3>
                    <div class="input-box">
                        <input type="text" placeholder="" name="filiere" value="<?php echo $filiere ?>" required>
                    </div>

                    <div class="btn">
                        <input type="submit" id="green" name="modifier" value="Modifier">
                        <a href="Dashboard.php" id="red">Annuler</a>
                    </div>

                    <?php




    ?>
            </form>


        </div>

    </nav>
</body>

</html>