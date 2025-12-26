<?php
session_start();

// Vérification de la connexion
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'project_bd');
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$user_id = $_SESSION['id'];
$success=false;
// Récupération des infos actuelles
$sql = "SELECT * FROM charity_owners WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Si le formulaire est soumis (modification)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $association_nom = $_POST['association_nom'];
    $association_adresse = $_POST['association_adresse'];
    $cin = $_POST['cin'];
    $sql_update = "UPDATE charity_owners SET nom=?, prenom=?, email=?, cin=?, nom_association=?, adresse_association=? WHERE id=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssssssi", $nom, $prenom, $email, $cin, $association_nom, $association_adresse, $user_id);
    $stmt->execute();

    //affichage de donnees apres mise a jour
    $sql = "SELECT * FROM charity_owners WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $success = true; 
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            <h1><strong>Mon Profil</strong></h1>

            <?php if ($success): ?>
                <div class="alert alert-success">Profil mis à jour avec succès.</div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']) ?>">
                </div>
                <div class="mb-3">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($user['prenom']) ?>">
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
                </div>
                <div class="mb-3">
                    <label>CIN</label>
                    <input type="text" name="cin" class="form-control" value="<?= htmlspecialchars($user['cin']) ?>" maxlength="8">
                </div>
                <div class="mb-3">
                    <label>Nom de l'association</label>
                    <input type="text" name="association_nom" class="form-control" value="<?= htmlspecialchars($user['nom_association']) ?>">
                </div>
                <div class="mb-3">
                    <label>Adresse de l'association</label>
                    <input type="text" name="association_adresse" class="form-control" value="<?= htmlspecialchars($user['adresse_association']) ?>">
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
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
