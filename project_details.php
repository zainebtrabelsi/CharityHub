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

    //liste  des donateurs
    $sql_donateurs = "SELECT donor.nom, donor.prenom, d.montant, d.date_donation FROM donations d
        INNER JOIN donateurs donor ON d.donateur_id = donor.id_donateur
        WHERE d.project_id = ?";
    $stmt_donateurs = $conn->prepare($sql_donateurs);
    $stmt_donateurs->bind_param("i", $projectId);
    $stmt_donateurs->execute();
    $result_donateurs = $stmt_donateurs->get_result();
    $donateurs = $result_donateurs->fetch_all(MYSQLI_ASSOC);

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
            font-family: 'Roboto', sans-serif;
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
        h1 {
            color: #e26d8f;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
        }
        p strong {
            color: #5e2a3a;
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
        .btn-delete {
            background-color: #d9534f;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 30px;
            margin-top: 15px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .btn-delete:hover {
            background-color: #d9534f;
            transform: scale(1.05);
            color:white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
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
            <div><strong>Montant collecté :</strong> <?= number_format($montant_collecte, 2) ?> DT</div>
            <div><strong>Montant restant :</strong> <?= number_format($montant_restant, 2) ?> DT</div>
        </div>
        <div class="progress-bar">
            <div class="progress-bar-fill" style="width: <?= $progress ?>%;"></div> 
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="projects_list.php" class="btn btn-return">← Retour à la liste des projets</a>
    </div>
    <?php if ($montant_collecte == 0): ?>
        <div class="text-center mt-3">
            <form action="delete_project.php" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');">
                <input type="hidden" name="project_id" value="<?= $projet['id'] ?>">
                <button type="submit" class="btn btn-delete">Supprimer le projet</button>
            </form>
        </div>
    <?php endif; ?>
</div>
<br>
<h1>Liste des donateurs</h1>
<table>
    <thead class="table-light">
        <tr>
            <th>Nom du Donateur</th>
            <th>Montant Donné (DT)</th>
            <th>Date du Don</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($donateurs as $donateur): ?>
            <tr>
                <td><?= htmlspecialchars($donateur['prenom']) . ' ' . htmlspecialchars($donateur['nom']) ?></td>
                <td><?= number_format($donateur['montant'], 2) ?> DT</td>
                <td><?= date('d-m-Y', strtotime($donateur['date_donation'])) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


</body>
</html>
