<?php
    session_start();
    $conn = new mysqli('localhost', 'root', '', 'project_bd');
    if ($conn->connect_error) {
        die("Erreur de connexion : " . $conn->connect_error);
    }

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo "Projet non trouvé.";
        exit;
    }

    $projectId = intval($_GET['id']);

    $sql = "SELECT * FROM projects WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $projectId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "Projet introuvable.";
        exit;
    }

    $projet = $result->fetch_assoc();

    //don
    $message = "";
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!isset($_SESSION['id_donateur'])) {
            $message = "Vous devez être connecté pour faire un don.";
        } else {
            $montant_don = floatval($_POST['montant_don']);

            $montant_restant = $projet['montant'] - $projet['montant_collecte'];
            if ($montant_don > 0 && $montant_don <= $montant_restant) {
                $id_donateur = $_SESSION['id_donateur'];
                $date = date("Y/m/d");

                // Insere dans donations
                $insert = $conn->prepare("INSERT INTO donations (donateur_id, project_id, montant, date_donation) VALUES (?, ?, ?, ?)");
                $insert->bind_param("iids", $id_donateur, $projectId, $montant_don, $date);
                $insert->execute();

                // Mettre a jour 
                $update = $conn->prepare("UPDATE projects SET montant_collecte = montant_collecte + ? WHERE id = ?");
                $update->bind_param("di", $montant_don, $projectId);
                $update->execute();

                $message = "Merci pour votre don de $montant_don DT !";
            } else {
                $message = "Montant invalide!";
            }
        }
    }
    $total_dons = 0;
    $id_donateur = $_SESSION['id_donateur'];
    $sql_total = "SELECT SUM(montant) AS total FROM donations WHERE donateur_id = ?";
    $stmt_total = $conn->prepare($sql_total);
    $stmt_total->bind_param("i", $id_donateur);
    $stmt_total->execute();
    $result_total = $stmt_total->get_result();
    if ($row = $result_total->fetch_assoc()) {
        $total_dons = $row['total'] ?? 0;
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du projet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #fff5f7, #ffecef);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px;
        }
        .card {
            max-width: 650px;
            margin: auto;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 2px solid #e26d8f;
            background-color: #fff9f9;
            padding: 30px;
        }
        h2 {
            color: #5e2a3a;
            font-weight: bold;
        }
        h4 {
            color: #e26d8f;
            font-weight: 600;
        }
        p strong {
            color: #5e2a3a;
        }
        .btn-donner {
            background-color: #5e2a3a;
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }
        .btn-donner:hover {
            background-color: #e26d8f;
            transform: scale(1.05); /*agrandir*/
        }
        .alert-info {
            background-color: #e26d8f;
            color: #fff;
            border: none;
            font-weight: 500;
        }
        .btn-return {
            background-color: #f9d4d8;
            color: #5e2a3a;
            padding: 10px 25px;
            border: none;
            border-radius: 30px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .btn-return:hover {
            background-color: #5e2a3a;
            color: #fff;
            transform: scale(1.05);
        }
        .form-label {
            color: #5e2a3a;
            font-weight: 500;
        }
        input.form-control {
            border: 1px solid #e26d8f;
            border-radius: 15px;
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
<div class="card">
    <h2 class="text-center mb-4"><?= htmlspecialchars($projet['titre']) ?></h2>
    <p><strong>Description :</strong> <?= nl2br(htmlspecialchars($projet['description'])) ?></p> <!--nl2br convertit \n en br-->
    <?php
        $montant_total = $projet['montant'];
        $montant_collecte = $projet['montant_collecte'];
        $montant_restant = $montant_total - $montant_collecte;
        $progress = ($montant_collecte / $montant_total) * 100;
    ?>
    <div class="montant-box">
        <div>
            <div><strong>Montant restant :</strong> <?= number_format($montant_restant, 2) ?> DT</div>
        </div>
        <div class="progress-bar">
            <div class="progress-bar-fill" style="width: <?= $progress ?>%;"></div> 
        </div>
    </div>
    <div class="mt-3 text-center">
        <h5 style="color:rgb(201, 53, 95);">Total de vos dons : <?= number_format($total_dons, 2) ?> DT</h5>
    </div>
    <hr>
    <h4>Faire un don 💖 </h4>
    
    <?php if (!empty($message)) echo "<div class='alert alert-info mt-3'>$message</div>"; ?>

    <form method="post" class="mt-3">
        <div class="mb-3">
            <label for="montant_don" class="form-label">Montant du don (DT)</label>
            <input type="number" class="form-control" name="montant_don" id="montant_don" step="0.01" required>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-donner">💖 Donner</button>
        </div>
    </form>

    <div class="text-center mt-4">
        <a href="projects_disponible.php" class="btn btn-return">← Retour à la liste des projets</a>
    </div>
</div>
</body>
</html>
