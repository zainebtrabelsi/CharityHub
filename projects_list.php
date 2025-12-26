<?php
    session_start();

    // Vérification si l'utilisateur est authentifié
    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    $conn = new mysqli('localhost', 'root', '', 'project_bd');
    if ($conn->connect_error) {
        die("Échec de la connexion : " . $conn->connect_error);
    }

    $owner_id = $_SESSION['id'];

    $sql = "SELECT * FROM projects WHERE owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $owner_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $projets = $result->fetch_all(MYSQLI_ASSOC); //on recupere toutes les projets à la fois b fetch all
        //MYSQLI_ASSOC signifie qu’on récupère les résultats sous forme de tableau associatif (avec les noms des colonnes comme clés, par exemple $projet['titre'], $projet['description'], etc).
    }
    $stmt->close();
    $conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Projets</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #fefefe;
            padding: 40px;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #e26d8f;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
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

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        h1 {
            text-align: center;
            color: #5e2a3a;
            margin-bottom: 30px;
        }
        /*hata l houniiii cv*/
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        th {
            background-color: #f9e6ea;
            color: #5e2a3a;
            font-size: 18px;
        }

        tr:nth-child(even) {
            background-color:rgba(94, 42, 58, 0.2);
        }

        tr:hover {
            background-color: #ffe5ec;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-info {
            background-color: #e26d8f;
            color: white;
        }

        .btn-info:hover {
            background-color: #5e2a3a;
        }

        p {
            text-align: center;
            color: #5e2a3a;
            font-size: 18px;
        }
        .montant-box {
            background: #fff0f3;
            border-left: 6px solid #e26d8f;
            padding: 15px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #7e0037;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .progress-bar {
            flex: 1;
            margin-left: 20px;
            height: 10px;
            background-color: #eee;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background-color: #e26d8f;
            width: 0;
        }
    </style>
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="nav-right">
                <a href="profile.php">Mon Profil</a>
                <a href="add_project.php">Ajouter un Projet</a>
                <a href="projects_list.php">Mes Projets</a>
                <form id="logoutForm" method="POST" action="logout.php" style="display:inline;"> <!--ythat bahdha les autres elements-->
                    <button type="submit" class="logout-btn" id="logout-btn" >Déconnexion</button>
                </form>
            </div>
        </nav>
    </header>

    <div class="container">
        <h1><strong>Liste de mes Projets</strong></h1>

        <?php if (count($projets) > 0): //si la req trajja des projets?> 
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Montant à Collecter</th>
                        <th>Date Limite</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($projets as $project): ?>
                        <?php
                            $montant_total = $project['montant'];
                            $montant_collecte = $project['montant_collecte'];
                            $montant_restant = $montant_total - $montant_collecte;
                            $progress = ($montant_total > 0) ? ($montant_collecte / $montant_total) * 100 : 0;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($project['titre']) ?></td>
                            <td>
                                <div class="montant-box">
                                    Montant restant : <?= $montant_restant ?> DT
                                    <div class="progress-bar">
                                        <div class="progress-bar-fill" style="width: <?= $progress ?>%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= date('d-m-Y', strtotime($project['date_limite'])) ?></td>
                            <td>
                                <a href="project_details.php?id=<?= $project['id'] ?>" class="btn btn-info">Voir Détails</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>❌ Vous n'avez ajouté aucun projet pour le moment.</p>
        <?php endif; ?>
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
