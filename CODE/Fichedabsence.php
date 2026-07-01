<?php
    include("connexion.php");
?>

<!DOCTYPE html>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SCR/STYLE/Ficheabsence.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Document</title>
</head>
    <body>

        <div class="sidebar">
            <div class="sidebar-brand">
                    <h2 style="font-size:2em;color:black;display:flex;align-items:center;font-weight:600">
                                <i class='bx bx-street-view' style="font-size:40px"></i> Gestion D'absence
                    </h2>
                </div>
                <div class="sidebar-menu">
                    <ul style="margin-left:-30px">
                        <li>
                            <a style="font-size:1.5em; display:flex;align-items:center;text-decoration:none" href="/SCR/CODE/Dashboard.php" class="active"><i class='bx bxs-dashboard' ></i>
                                    <span style="color: rgb(59, 5, 59);margin-left:10px">Dashboard</span></a>
                        </li>
                        <li>
                            <a style="font-size:1.5em; display:flex;align-items:center;text-decoration:none" href="/SCR/CODE/etudiants.php"><i class='bx bxs-user-circle' ></i>
                                    <span style="color: rgb(59, 5, 59);margin-left:10px">Etudiants</span></a>
                        </li>
                        <li>
                            <a style="font-size:1.5em; display:flex;align-items:center;text-decoration:none"  style="text-decoration:none" href="/SCR/CODE/Fichedabsence.php"><i class='bx bx-table' ></i>
                                    <span  style="color: rgb(59, 5, 59);margin-left:10px">Fiche D'absence </span></a>
                        </li>
                        <li>
                            <a style="font-size:1.5em; display:flex;align-items:center;text-decoration:none" href="/SCR/CODE/marquer_absence.php"><i class='bx bx-task' ></i>
                                    <span style="color:rgb(59, 5, 59);margin-left:10px">Marquer une absence </span></a>
                        </li>
                    
                        <li>
                            <a  style="font-size:1.5em; display:flex;align-items:center;text-decoration:none" href="/SCR/CODE/Justification.php"><i class='bx bx-edit' ></i>
                                    <span  style="color: rgb(59, 5, 59);margin-left:10px">Justifications </span></a>
                        </li>

                        
                        <li>
                            <a  style="font-size:1.5em; display:flex;align-items:center ;margin-top:190px;text-decoration:none"  href="/SCR/index.php"><i class='bx bx-log-out' ></i>
                                    <span  style="color: rgb(59, 5, 59);margin-left:10px">Se Deconnecter </span></a>
                        </li>
                    </ul>

                </div>
            </div>

        </div>

            <div class="Recherche">
                    <form method="POST" action="" style="margin-left:30px">
                        <h4>Rechercher par Matricule :</h4>
                        <input  name="no" type="number" min=0 placeholder="Matricule" id="rr">
                        <input name="Ano" type="submit" value="Appliquer" id="bt">
                    </form>
                    <form method="POST"action="">
                    <h4>Rechercher par Filiere :</h4>
                    <select name="fi" id="rr">
                        <option value="Prepa 3il"> Prepa 3il</option>
                        <option value="Prepa SIGMA">Prepa SIGMA</option>
                        <option value="GL">GL</option>  
                    </select>
                        <input type="submit"name="Afi" value="Appliquer" style="color:purple;background-color:white;border:2px solid purple ; height: 5vh;
    width: 150px;
    border-radius: 10px;
    margin-left: 150px;"  >
                    </form>
                    <form  method="POST" action="" style="margin-right:45px">
                    <h4>Rechercher par Niveau :</h4>
                    <select name="ni" id="rr">
                        <option value="1">Niveau 1</option>
                        <option value="2"> Niveau 2</option>
                        <option value="3"> Niveau 3</option>
                        <option value="4">Niveau  4</option>
                        <option value="5">Niveau  5</option>
                    </select>
                        <input type="submit" name="Ani" value="Appliquer"  id="bt">
                    </form>

                    <a href="" id="rie">Reinitialiser</a>
            </div>
<div style="width: 100%;height:2px;background-color:whitesmoke;margin-top:12px"></div>
        <div style="margin-top: 30px;margin-left:30px">

                    <h2>Tableau des Absences</h2>
                    <br>
                    <table class="table">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Prenom</th>
                            <th>Ecole</th>
                            <th>Niveau</th>
                            <th>Filiere</th>
                            <th>Total d'absences</th>
                            <th>Action</th>
                            
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $getRows = $bdd->query("SELECT * FROM absence");

                        
        if (isset($_POST['Ano']) &&  !empty($_POST["no"]) ) {
            $no=$_POST["no"];
            $sql = "SELECT * FROM `absence` WHERE ideleve=$no;";
            $getRows = $bdd->query($sql);

        }
                        
        if (isset($_POST['Afi'])) {

            $fi=$_POST["fi"];
            $sql = "SELECT * FROM `absence` WHERE filiere='$fi';";
            $getRows = $bdd->query($sql);

        }
                        
        if (isset($_POST['Ani'])) {

            $ni=$_POST["ni"];
            $sql = "SELECT * FROM `absence` WHERE niveau='$ni';";
            $getRows = $bdd->query($sql);

        }


                        if($getRows->rowCount() > 0){
                        while($row = $getRows->fetch()){ ?>
                            <tr>
                                
                                <td><?=  $row["ideleve"]; ?></td>
                                <td><?= 
                                $id=$row["ideleve"];
                                $nom_serveur = "localhost";
                $utilisateur = "root";
                $mot_de_passe = "";
                $nom_bd = "etudiant";


                $connexion = mysqli_connect($nom_serveur, $utilisateur, $mot_de_passe, $nom_bd);

                $sql = "SELECT nom FROM `etudiant` WHERE matricule= $id";
                $result=$connexion->query($sql);
                $tt=$result->fetch_assoc();
                echo $tt["nom"];
                $id="";
                                
                                
                                ?></td>
                                <td><?=        
                                $id=$row["ideleve"];
                                $nom_serveur = "localhost";
                $utilisateur = "root";
                $mot_de_passe = "";
                $nom_bd = "etudiant";


                $connexion = mysqli_connect($nom_serveur, $utilisateur, $mot_de_passe, $nom_bd);

                $sql = "SELECT * FROM `etudiant` WHERE matricule= $id";
                $result=$connexion->query($sql);
                $tt=$result->fetch_assoc();
                echo $tt["prenom"];
                ?></td>
                                <td><?=       
                                $id=$row["ideleve"];
                                $nom_serveur = "localhost";
                $utilisateur = "root";
                $mot_de_passe = "";
                $nom_bd = "etudiant";


                $connexion = mysqli_connect($nom_serveur, $utilisateur, $mot_de_passe, $nom_bd);

                $sql = "SELECT * FROM `etudiant` WHERE matricule= $id";
                $result=$connexion->query($sql);
                $tt=$result->fetch_assoc();
                echo $tt["ecole"];?></td>
                                <td><?=  $row["niveau"]; ?></td>
                                <td><?=  $row["filiere"]; ?></td>
                                <td><?=  $row["totaabsence"]; ?></td>

                                <td>
                                    <a class="btn btn-primary btn-sm" href="/SCR/CODE/Consulter.php?matricule=<?=  $row["ideleve"]; ?>" style="background-color:purple;border:none">Consulter</a>
                                </td>
                            </tr>
                        <?php
                        }
                    }else{ ?>
                        <tr>
                            <td colspan="13" style="text-align: center">Aucune donnees</td>
                        </tr>
                        <?php
                    }
                        ?>
                    </tbody>
                    </table>
        </div>

    </body>
</html>