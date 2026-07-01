<?php
    include("connexion.php");
?>

<!DOCTYPE html>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SCR/STYLE/Consulter.css">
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
                            <a  style="font-size:1.5em; display:flex;align-items:center;text-decoration:none" href=""><i class='bx bx-edit' ></i>
                                    <span  style="color: rgb(59, 5, 59);margin-left:10px">Justifications </span></a>
                        </li>

                        
                        <li>
                            <a  style="font-size:1.5em; display:flex;align-items:center ;margin-top:190px;text-decoration:none" href=""><i class='bx bx-log-out' ></i>
                                    <span  style="color: rgb(59, 5, 59);margin-left:10px">Se Deconnecter </span></a>
                        </li>
                    </ul>
                </div>
        </div>
</div>