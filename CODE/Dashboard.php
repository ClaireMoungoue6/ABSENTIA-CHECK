<?php
    include("connexion.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landinds/line-awersome/line-awersome/1.3.0/css/line-awersome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-betal/dist/css/bootstrap">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        
    <link rel="stylesheet" href="/scr/style/Dashboard.css">
</head>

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
                    <a  style="font-size:1.5em; display:flex;align-items:center;margin-top:45px" href="/SCR/CODE/Justification.php"><i class='bx bx-edit' ></i>
                            <span  style="color: rgb(59, 5, 59);margin-left:10px">Justifications </span></a>
                </li>

                
                <li>
                    <a  style="font-size:1.5em; display:flex;align-items:center ;margin-top:190px" href="/SCR/index.php"><i class='bx bx-log-out' ></i>
                            <span  style="color: rgb(59, 5, 59);margin-left:10px">Se Deconnecter </span></a>
                </li>
            </ul>

        </div>
        <div class="main-content">
            <header>
                <h2>
                    <label for="">
                    <i class='bx bxs-dashboard' ></i></span>
                    </label>
                    Dashboard
                </h2>
                <div class="search-wrapper">
                <i class='bx bx-search-alt-2' style="font-size:1.3em"></i></span>
                    <input style="Width:350px;border-radius:10px"type="search" placeholder="Search here.... " />
                </div>
                <div class="user-wrapper">
                    <img src="/scr/img/girl.jpg" width="30px" height="30px" alt="">
                    <div>
                        <h4>Kaze Djamen</h4>
                        <small>Super admin</small>
                    </div>
                </div>
            </header>

            <main>
                <div class="cards">
                    <div class="card-single" style="border: 2px solid purple;color:purple">
                        <div >
                            <h2 style="color:purple">01</h2>
                            <span style="color:purple">Administrateurs</span>
                        </div>
                        <div>
                        <i  style="font-size:3.5em;margin-left:10px;margin-top:-10px;color:purple" style="" class='bx bxs-user-rectangle'></i>
                        </div>
                    </div>
                    <div class="card-single"style="border:none;color:white;background: linear-gradient(135deg, rgb(107, 5, 145),rgb(225, 37, 200));">
                        <div>
                            <h2 style="color:white">36</h2>
                            <span style="color:white">Etudiants</span>
                        </div>
                        <div>
                        <i  style="font-size:3.5em;margin-left:50px;margin-top:-10px;color:white" class='bx bx-user-circle' ></i>
                        </div>
                    </div>

                    <div class="card-single" style="border:2px solid purple;color:purple">
                        <div>
                            <h2 style="color:purple">10</h2>
                            <span style="color:purple">Filieres</span>
                        </div>
                        <div>
                        <i style="font-size:3.5em;margin-left:60px;margin-top:-10px;color:purple" style="" class='bx bx-clipboard' ></i>
                        </div>
                    </div>
                    <div class="card-single" style="border:none;color:white;background: linear-gradient(135deg, rgb(107, 5, 145),rgb(225, 37, 200));">
                        <div>
                            <h2 style="color:white">79</h2>
                            <span style="color:white">Absences</span>
                        </div>
                        <div>
                        <i style="font-size:3.5em;margin-left:50px;margin-top:-10px;color:white" style="" class='bx bxs-user-x'></i>
                        </div>
                    </div>       
                </div>
            </main>
        </div>

    </div>
    <div class="container my-5"></div>
 
</body>

</html>