<?php
    include("connexion.php");

    $da="";
    $ho="";
    $ma="";
    $abs="";
    if (isset($_POST['abs'])) {
        $da=$_POST["da"];
        $ho=$_POST["ho"];
        $ma=$_POST["ma"];


    }

?>

<!DOCTYPE html>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SCR/STYLE/marquer_absence.css">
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
                    <a  style="font-size:1.5em; display:flex;align-items:center ;margin-top:190px;text-decoration:none" href="/SCR/index.php"><i class='bx bx-log-out' ></i>
                            <span  style="color: rgb(59, 5, 59);margin-left:10px">Se Deconnecter </span></a>
                </li>
            </ul>
        </div>
    </div>

    <div style="margin-top:-310px;display:flex;width:100%;justify-content:space-between;margin-bottom:10px" id="rii">
        <form action="" method=POST style="width:50%;border:2px solid whitesmoke; padding-left:10px;padding-top:10px" > 
    <h2 style="font-size:2em;margin-top:15px">Trier par</h2>
    <div style="display:flex;margin-top:20px;justify-content:space-between;width:90%">
       <div>
    <h4 style="font-weight:400"> Semestre</h4>
    <select name="se" id="choix" style="
    width:150px;
    height: 5vh;
" >
       <option value="Semestre 1">Semestre 1</option>
         <option value="Semestre 2">Semestre 2</option>
  </select>
</div>

<div>
    <h4 style="font-weight:400">Filiere</h4>
    <select name="fi" id="choix" style="
    width:150px;
    height: 5vh;
" >
        <option value="Prepa 3il"> Prepa 3il</option>
        <option value="Prepa SIGMA">Prepa SIGMA</option>
        <option value="GL">GL</option>
        
    </select>
</div> 

<div>
    <h4 style="font-weight:400">Niveau</h4>
    <select name="ni" id="choix" style="
    width:150px;
    height: 5vh;
" >
        <option value="1">Niveau 1</option>
        <option value="2"> Niveau 2</option>
        <option value="3"> Niveau 3</option>
        <option value="4">Niveau  4</option>
        <option value="5">Niveau  5</option>
    </select>
</div> 

    </div>

<input type="submit" name="cher" value="Chercher" style="border:none;color:white ;width:120px;height:4vh;border-radius:5px;background-color:purple;margin-top:20px ;margin-bottom:20px ;margin-left:398px">
        </form>
    
        <form action="" methode= POST style="width:50%;padding-left:15px;padding-top:10px;border:2px solid whitesmoke;">
              <H2 style="font-size:2em;margin-top:15px">Marquer absence</H2>
              <div style="display:flex;margin-top:20px;justify-content:space-between;width:90%">
                    <div>
                <H4 style="font-weight:400">Date</H4>
                <input type="date"  name="da" style="
    width:150px;
    height: 5vh;
" >
            </div>
          
<div>
    <h4 style="font-weight:400">Horaire</h4>
    <select name="ho" id="choix" style="
    width:150px;
    height: 5vh;
" >
        <option value="">08H00-09H50'</option>
        <option value="">10H10'-12H00</option>
        <option value=""> 13H00-14H50'</option>
        <option value="">15H10'-17H</option>
    </select>
</div> 
            <div>
                <h4 style="font-weight:100" >Matiere</h4>
                <input type="text" name="ma" style="
    width:150px;
    height: 5vh;
" >
            </div>
              </div>
      
        <input type="submit" name="abs" value="Marquer absence" style="border:purple 2px solid ;color:purple;width:150px;height:4vh;border-radius:5px;background-color:transparent;margin-top:20px ;margin-bottom:20px ;margin-left:364px">
        </form>
    </div>

    <div style="margin-top: 20px;margin-left:10px">
    <h2>Liste des Etudiants</h2>
    <table class="table" >
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Sexe</th>
            <th>Ecole</th>
            <th>Niveau</th>
            <th>Filiere</th>
            <th>Statut</th>
            <th>Etat</th>
            
        </tr>
    </thead>
    <tbody>
        <?php
$se="";
$fi="";
$ni="";
$cher="";




        $getRows = $bdd->query("SELECT * FROM etudiant");

        if (isset($_POST['cher'])) {

            $se=$_POST["se"];
            $fi=$_POST["fi"];
            $ni=intval($_POST["ni"]);

            $sql = "SELECT * FROM `etudiant` WHERE filiere='$fi' AND niveau=$ni;";
            $getRows = $bdd->query($sql);

        }

        if($getRows->rowCount() > 0){
        while($row = $getRows->fetch()){ ?>
            <tr>
                <td><?=  $row["matricule"]; ?></td>
                <td><?= $row["nom"]; ?></td>
                <td><?=  $row["prenom"]; ?></td>
                <td><?=  $row["sexe"]; ?></td>
                <td><?=  $row["ecole"]; ?></td>
                <td><?=  $row["niveau"]; ?></td>
                <td><?=  $row["filiere"]; ?></td>
                <td>
                    <form action="" method="POST">
                    <input class="btn btn-primary btn-sm" value="Present" name="Present" type="submit">
                    <Input class="btn btn-danger btn-sm" value="Absent" type="submit"  name="Absent">    
                    </form>
                                   
                </td>
                <td>
                    <?php
                    if (isset($_POST['Present'])){
                        echo "Present";
                    } else if (isset($_POST['Absent'])){
                        echo "Absent";
                    }
                    ?>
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