<?php
session_start();

if (!isset($_SESSION['id_donateur'])) {
    header("Location: login_donateur.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "project_bd");

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$mot_cle = "";
$sql = "SELECT * FROM projects WHERE date_limite >= CURDATE() AND montant_collecte < montant";

if (isset($_GET['recherche']) && !empty(trim($_GET['recherche']))) {
    $mot_cle = $conn->real_escape_string($_GET['recherche']);
    $sql .= " AND description LIKE '%$mot_cle%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Projets Disponibles</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #fefefe;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        form {
            text-align: center;
            margin-bottom: 30px;
        }

        input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            padding: 10px 20px;
            background-color: #5e2a3a;
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-left: 10px;
        }

        button:hover {
            background-color: #dd939b;
        }

        ul {
            list-style: none;
            padding: 0;
            max-width: 900px;
            margin: 0 auto;
        }

        li {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
        }

        .project-title {
            font-size: 1.5em;
            color: #5e2a3a;
            margin-bottom: 10px;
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


    </style>
</head>
<body>
<header>
    <nav class="navbar">
        <div class="nav-right">
            <a href="projects_disponible.php">Liste des projets</a>
            <a href="liste_des_dons.php">Mes dons</a>
            <form id="logoutForm" method="POST" action="logout.php" style="display:inline;"> <!--ythat bahdha les autres elements-->
                <button type="submit" class="logout-btn" id="logout-btn" >Déconnexion</button>
            </form>
        </div>
    </nav>
</header>

    <h1>Liste des projets disponibles</h1>

    <form method="GET" action="">
        <input type="text" name="recherche" placeholder="Rechercher par mot clé..." value="<?= htmlspecialchars($mot_cle) ?>">
        <button type="submit">Rechercher</button>
    </form>

    <hr>

    <?php if ($result->num_rows > 0): ?>
        <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                $montant_total = $row['montant'];
                $montant_collecte = $row['montant_collecte'];
                $montant_restant = $montant_total - $montant_collecte;
                $progress = ($montant_collecte / $montant_total) * 100;
            ?>
            <li>
                <div class="project-title"><?= htmlspecialchars($row['titre']) ?></div>
                <div class="montant-box">
                    Montant restant : <?= $montant_restant ?> DT
                    <div class="progress-bar">
                        <div class="progress-bar-fill" style="width: <?= $progress ?>%;"></div> <!--lwidth hwa l %-->
                    </div>
                </div>
                <a href="project_details_don.php?id=<?= $row['id'] ?>">Voir Détails</a>
            </li>
        <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p style="text-align:center;"> ❌ Aucun projet correspondant trouvé pour "<strong><?= htmlspecialchars($mot_cle) ?></strong>"</p>
    <?php endif; ?>

    <?php $conn->close(); ?>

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
