<?php 
session_start();
$erreur= "";
$conn = new mysqli('localhost', 'root', '', 'project_bd');  // Connexion à la base de données

if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == 'POST'){ 
    $pseudo = $_POST['pseudo'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $sql = "SELECT * FROM donateurs WHERE pseudo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $pseudo); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); 
    
        // Vérifier si le mot de passe est correct
        if(password_verify($mot_de_passe, $row['mot_de_passe'])){
            $_SESSION['pseudo'] = $row['pseudo'];
            $_SESSION['id_donateur'] = $row['id_donateur'];

            header('Location: projects_disponible.php');
            exit();
        } else {
            $erreur = "Mot de passe incorrect xD";
        }
    } else {
        $erreur = "Pseudo non trouvé";
    }

}  
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 400px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        body {
            background-color: #5e2a3ac2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .btn-primary {
            background-color: #5e2a3a;
            color: white;
            border-radius: 10px;
            border-color: #5e2a3a;
        }
        .btn-primary:hover {
            background-color: #dd939b;
            border-color: #dd939b;
        }
        .error-message {
            color: red;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center" style="color: #5e2a3a;">Se connecter</h2>
        <?php if (isset($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>
        <form id="loginform1" method="post" action="login_donateur.php">
            <div class="mb-3">
                <label class="form-label">Pseudo</label>
                <input type="text" class="form-control" id="pseudo" name="pseudo" required placeholder="Uniquement des lettres">
                <div class="error-message" id="pseudo-error"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required placeholder="8 caractères minimum, finissant par $ ou #">
                <div class="error-message" id="password-error"></div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
            <div class="text-center mt-3">
                <p>Vous n'avez pas de compte ? <a href="inscription_donateur.php" style="color: #5e2a3a;"><b>S'inscrire</b></a></p>
            </div>
        </form>
    </div>
    <script>
    document.getElementById("loginform1").addEventListener("submit", function(event) {
        let isValid = true;
        let pseudo = document.getElementById("pseudo").value;
        let password = document.getElementById("mot_de_passe").value;

        if (!/^[a-zA-Z]+$/.test(pseudo)) {
            isValid = false;
            document.getElementById("pseudo-error").textContent = "Le pseudo ne doit contenir que des lettres.";
        } else {
            document.getElementById("pseudo-error").textContent = "";
        }

        if (!/^.{7,}[#$]$/.test(password)) {
            isValid = false;
            document.getElementById("password-error").textContent = "Le mot de passe doit comporter au moins 8 caractères et finir par $ ou #.";
        } else {
            document.getElementById("password-error").textContent = "";
        }

        if (!isValid) {
            event.preventDefault();  
        }
    });
</script>
</body>
</html>


