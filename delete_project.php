<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'project_bd');
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = intval($_POST['project_id']);
    $sql = "DELETE FROM projects WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $projectId);
    if ($stmt->execute()) {
        header("Location: projects_list.php?success=1");
    } else {
        echo "Erreur lors de la suppression.";
    }
}
?>
