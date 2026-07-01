<?php
    include("connexion.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form in html and CSS | codehal</title>
    <link rel="stylesheet" href="/SCR/STYLE/Justification.css">
</head><link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<body>
<div class="sidebar">
        <div class="sidebar-brand">
            <h2 style="font-size:2em">
            <i class='bx bx-street-view' style="font-size:40px"></i> Gestion D'absence
            </h2>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li>
                    <a style="font-size:1.5em; display:flex;align-items:center" href="/SCR/CODE/Dashboard.php" class="active"><i class='bx bxs-dashboard' ></i>
                            <span style="color: rgb(59, 5, 59);margin-left:10px">Dashboard</span></a>
                </li>
                <li>
                    <a style="font-size:1.5em; display:flex;align-items:center;margin-top:45px;" href="/SCR/CODE/etudiants.php"><i class='bx bxs-user-circle' ></i>
                            <span style="color: rgb(59, 5, 59);margin-left:10px">Etudiants</span></a>
                </li>
                <li>
                    <a style="font-size:1.5em; display:flex;align-items:center;margin-top:45px"  style="text-decoration:none" href="/SCR/CODE/Fichedabsence.php"><i class='bx bx-table' ></i>
                            <span  style="color: rgb(59, 5, 59);margin-left:10px">Fiche D'absence </span></a>
                </li>
                <li>
                    <a style="font-size:1.5em; display:flex;align-items:center;margin-top:45px" href="/SCR/CODE/marquer_absence.php"><i class='bx bx-task' ></i>
                            <span style="color:rgb(59, 5, 59);margin-left:10px">Marquer une absence </span></a>
                </li>
              
                <li>
                    <a  style="font-size:1.5em; display:flex;align-items:center;margin-top:45px"href="/SCR/CODE/Justification.php"><i class='bx bx-edit' ></i>
                            <span  style="color: rgb(59, 5, 59);margin-left:10px">Justifications </span></a>
                </li>

                
                <li>
                    <a  style="font-size:1.5em; display:flex;align-items:center ;margin-top:190px"  href="/SCR/index.php"><i class='bx bx-log-out' ></i>
                            <span  style="color: rgb(59, 5, 59);margin-left:10px">Se Deconnecter </span></a>
                </li>
            </ul>

       
            </div> 
        </div>
    <nav class="navbar">
        <div class="aj">
            <a href="#" class="Logo" style="font-weight:600;margin-top:40px;">JUSTIFICATION</a>
        </div>

        <div class="navlinks" style="margin-top:40px">
            <form action="">
                <h3>Matricule  de l'Etudiant:</h3>
                <div class="input-box">
                    <input id="r" type="text" placeholder="Entrer le Matricule" required>
                </div>

                <h3>Date :</h3>
                <div class="input-box">
                    <input type="Test" placeholder="jj/mm/aaaa" required>
                </div>

                <h3>Horaire :</h3>
                <div class="input-box">
                    <input type="Test" placeholder="heure d'habsence" required>
                </div>
                <h3>Matiere:</h3>
                <div class="input-box">
                    <input type="Test" placeholder="Entrer la Matiere" required>
                </div>


                     <h3>Etat :</h3>
                <div class="input-box">
                    <input  style="height:20vh"type="Test" placeholder="Entrer la justification" required>
                    </select>
                </div>

                <div class="btn"> 
                    <button type="submit" id="green"> Ajouter</button>
                    <button type="submit" id="red">Annuler</button>
                </div>


            </form>


        </div>

    </nav>
</body>

</html>