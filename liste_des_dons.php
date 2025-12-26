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

$id_donateur = $_SESSION['id_donateur'];

$sql = "SELECT p.titre, d.montant, d.date_donation
        FROM donations d 
        JOIN projects p ON d.project_id = p.id 
        WHERE d.donateur_id = ? 
        ORDER BY d.date_donation DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_donateur);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Dons</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #fefefe;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #5e2a3a;
            margin-bottom: 40px;
        }

        .don-container {
            max-width: 800px;
            margin: auto;
        }

        .don-card {
            background-color: #fff;
            border-left: 8px solid #dd939b;
            margin-bottom: 20px;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s ease-in-out;
        }

        .don-card:hover {
            transform: scale(1.01);
        }

        .don-card h2 {
            color: #5e2a3a;
            font-size: 20px;
        }

        .don-info {
            margin-top: 10px;
            font-size: 16px;
            color: #333;
        }

        .amount {
            color: #dd939b;
            font-weight: bold;
        }

        .date {
            color: #888;
            font-size: 14px;
        }

        .no-don {
            text-align: center;
            font-size: 18px;
            color: #999;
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
    <h1>Mes Dons</h1>

    <div class="don-container">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="don-card">
                    <h2><?= htmlspecialchars($row['titre']) ?></h2>
                    <div class="don-info">
                        Montant : <span class="amount"><?= $row['montant'] ?> DT</span><br>
                        <span class="date">Effectué le <?= date('d/m/Y', strtotime($row['date_donation'])) ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-don">Vous n'avez effectué aucun don pour le moment.</p>
        <?php endif; ?>
    </div>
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

