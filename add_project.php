<?php
session_start();
if (!isset($_SESSION['id'])) { //si user n'est pas connecte variable de session definit wakt ily l user se connecte avec succee
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'project_bd');
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $montant = $_POST['montant'];
    $date_limite = $_POST['date_limite'];
    $owner_id = $_SESSION['id']; //bch nekhdou lid  du respo ml session 

    $sql = "INSERT INTO projects (titre, description, montant, date_limite, owner_id)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsi", $titre, $description, $montant, $date_limite, $owner_id);

    if ($stmt->execute()) {
        $success = "Projet ajouté avec succès !";
    } else {
        $error = "Erreur lors de l'ajout du projet.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Ajouter un projet</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

        <style>
            body {
                font-family: 'Roboto', sans-serif;
                background: #fefefe;
                padding: 40px;
            }
            h1 {
                text-align: center;
                color: #e26d8f;
            }

            .btn-primary {
                padding: 10px 20px;
                background-color: #5e2a3a;
                border: none;
                color: white;
                border-radius: 8px;
                font-size: 16px;
                cursor: pointer;
                margin: 20px auto 0 auto; 
                display: block;
            }

            .btn-primary:hover {
                background-color: #dd939b;
            }
            label {
                font-weight: bold;
                color: #5e2a3a;
            }
            .card {
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
                background-color: #fff;
                width:600px;
            }
            .container {
                margin-top: 20px;
                max-width: 700px;
            }
            a {
                display: inline-block;
                margin-top: 15px;
                text-decoration: none;
                color: #e26d8f;
                font-weight: bold;
            }
            header {
                background-color:rgb(210, 182, 190);
                padding: 15px 30px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                margin-bottom: 30px;
            }
            .navbar {
                display: flex;
                justify-content: flex-end;
                align-items: center;
            }

            .nav-right a {
                margin-left: 20px;
                text-decoration: none;
                color: #5e2a3a;
                font-weight: 600;
                font-size: 16px;
            }

            .nav-right a:hover {
                color: #e26d8f;
                text-decoration: underline;
            }

            .logout-btn {
                margin-left: 20px;
                padding: 8px 16px;
                background-color: #e26d8f;
                border: none;
                border-radius: 6px;
                color: white;
                cursor: pointer;
                font-weight: bold;
            }

            .logout-btn:hover {
                background-color: #5e2a3a;
            }

            .logout-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 20px;
            background-color: #e26d8f;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            opacity: 0;
            visibility: hidden; /*invisible au depart*/
            transition: opacity 1s, visibility 1s;
            }

            .show-message {
                opacity: 1;
                visibility: visible;
            }
    </style>
    </head>
    <body>
    <header>
        <nav class="navbar">
            <div class="nav-right">
                <a href="profile.php">Mon Profil</a>
                <a href="add_project.php">Ajouter un Projet</a>
                <a href="projects_list.php">Voir mes Projets</a>
                <form id="logoutForm" method="POST" action="logout.php" style="display:inline;"> 
                    <button type="submit" class="logout-btn" id="logout-btn" >Déconnexion</button>
                </form>
            </div>
        </nav>
    </header>


    <div class="container">
        <div class="card">

                <h1><b>Ajouter un projet d’aide à financer</b></h1>


                <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
                <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST" action="add_project.php">
                    <div class="mb-3">
                        <label class="form-label">Titre du projet</label>
                        <input type="text" class="form-control" name="titre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description du projet</label>
                        <textarea class="form-control" name="description" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Montant à collecter (en DT)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="montant" step="0.01" required>
                            <span class="input-group-text">DT</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date limite pour la collecte</label>
                        <input type="date" class="form-control" name="date_limite" required>
                    </div>
                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary">Ajouter le projet</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
    document.addEventListener("DOMContentLoaded", function () {
        const logoutBtn = document.getElementById("logout-btn");
        const logoutForm = document.getElementById("logoutForm");

        logoutBtn.addEventListener("click", function (e) {
            e.preventDefault();
            const messageBox = document.createElement("div");
            messageBox.innerHTML = "Déconnexion en cours...";
            messageBox.classList.add("logout-message");

            document.body.appendChild(messageBox);

            // Animation 
            setTimeout(function () { messageBox.classList.add("show-message");}, 100);

            setTimeout(function () { messageBox.classList.remove("show-message");
                setTimeout(function () { logoutForm.submit(); }, 500); // yestana 0.5 sec mbaad mnamlmou remove ll msg
            }, 3000); // on affiche le msg pour 3 sec
        });
    });
    </script>
    </body>
</html>
