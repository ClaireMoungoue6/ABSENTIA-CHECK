<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form in html and CSS | codehal</title>
    <link rel="stylesheet" href="Ajouter Filière.css">
</head>

<body>
    <nav class="navbar">
        <div class="aj">
            <a href="#" class="Logo"> Ajouter Filière</a>
        </div>

        <div class="navlinks">
            <form action="">
                <h3>Nom de la Filiére :</h3>
                <div class="input-box">
                    <input id="r" type="text" placeholder=" Nom de la Filière" required>
                </div>

                <h3>Abreviation de la Filière :</h3>
                <div class="input-box">
                    <input type="Test" placeholder="Abreviation" required>
                </div>
                <h3>Niveau :</h3>
                <div class="input-box">
                    <select name="" id="choix">
                        <option value="">Niveau 1</option>
                        <option value="">Niveau 2</option>
                        <option value="">Niveau 3</option>
                        <option value="">Niveau 4</option>
                        <option value="">Niveau 5</option>
                    </select>
                </div>
                <h3>Ecole :</h3>
                <div class="input-box"> 
                    <select name="" id="choix">
                        <option value="">3iL</option>
                        <option value="">TI</option>
                        <option value="">GENIE LOGICIEL (GL)</option>
                        <option value="">PISTI</option>
                        <option value="">SIGMA</option>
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