<?php
$erreurs = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "project_bd");
    if ($conn->connect_error) die("Erreur connexion : " . $conn->connect_error);

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $cin = trim($_POST['cin']);
    $email = trim($_POST['email']);
    $pseudo = trim($_POST['pseudo']);
    $password =trim($_POST['mot_de_passe']);

    // Validation des données
    if (!preg_match("/^[0-9]{8}$/", $cin)) $erreurs[] = "Le CIN doit contenir exactement 8 chiffres";
    if (!preg_match("/^[a-zA-Z]+$/", $pseudo)) $erreurs[] = "Le pseudo ne doit contenir que des lettres.";
    if (!preg_match("/^[a-zA-Z0-9]{7,}[\$#]$/", $password)) $erreurs[] = "Le mot de passe doit comporter au moins 8 caractères et se terminer par $ ou #.";
    if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email))  $erreurs[] = "Email invalide.";

    // Si pas d'erreurs, insertion dans la base de données
    if (empty($erreurs)) {
        $password_hash =password_hash($password,PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO donateurs (nom, prenom, email, pseudo, mot_de_passe,cin) VALUES (?, ?, ?, ?, ?,?)");
        $stmt->bind_param("ssssss", $nom, $prenom, $email, $pseudo, $password_hash,$cin);

        if ($stmt->execute()) {
            $success = "Inscription réussie !";
            session_start();
            $_SESSION['id_donateur'] = $stmt->insert_id; // Récupère l'ID auto-incrémenté du nouvel utilisateur
            header("Location: projects_disponible.php");
            exit();
        } else {
            $erreurs[] = "Erreur lors de l'inscription : " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Inscription Donateur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
    <style>
        .container {
            max-width: 700px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }

        body {
            background-color: #5e2a3ac2;
        }

        .btn {
            background-color: #5e2a3a;
            color: white;
            border-radius: 10px;
            cursor:pointer;
        }

        .btn:hover {
            background-color: #dd939b;
        }

        .error-message {
            color: red;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center" style="color: #5e2a3a;">Inscription Donateur</h2>

        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-danger">
                <?php foreach ($erreurs as $e) echo "<div>$e</div>"; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form id="registerform1" method="post" action="">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" class="form-control" name="nom" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" class="form-control" name="prenom" required>
            </div>

            <div class="mb-3">
                <label class="form-label">CIN</label>
                <input type="text" class="form-control" id="cin" name="cin" required>
                <div class="error-message" id="cin-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="error-message" id="email-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Pseudo</label>
                <input type="text" class="form-control" id="pseudo" name="pseudo" required>
                <div class="error-message" id="pseudo-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required placeholder="8 caractères minimum, finissant par $ ou #">
                <div class="error-message" id="password-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmer le mot de passe</label>
                <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
                <div class="error-message" id="confirm-password-error"></div>
            </div>

            <button type="submit" class="btn w-100">S'inscrire</button>
            <div class="text-center mt-3">
                <p>Vous avez déjà un compte ? <a href="login_donateur.php" style="color: #5e2a3a;"><b>Log in</b></a></p>
            </div>
        </form>
    </div>
    <script>
        document.getElementById("registerform1").addEventListener("submit", function(event) {
            let valid = true;

            let pseudo = document.getElementById("pseudo").value;
            let password = document.getElementById("mot_de_passe").value;
            let cin = document.getElementById("cin").value;
            let email = document.getElementById("email").value;

            let pseudoError = document.getElementById("pseudo-error");
            let passwordError = document.getElementById("password-error");
            let cinError = document.getElementById("cin-error");
            let emailError = document.getElementById("email-error");

            let pseudoexp = /^[a-zA-Z]+$/;
            let passwordexp = /^[a-zA-Z0-9]{7,}[\$#]$/;
            let cinexp = /^[0-9]{8}$/;
            let emailExp = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            let confirmPassword = document.getElementById("confirm_password").value;
            if (password !== confirmPassword) {
                document.getElementById("confirm-password-error").textContent = "Les mots de passe ne correspondent pas.";
                valid = false;
            }

            function validateField(value, regex, errorDiv, message) {
                if (!regex.test(value)) {
                    errorDiv.textContent = message;
                    valid = false;
                } else {
                    errorDiv.textContent = "";
                }
            }

            validateField(pseudo, pseudoexp, pseudoError, "Le pseudo doit contenir uniquement des lettres.");
            validateField(password, passwordexp, passwordError, "Le mot de passe doit comporter au moins 8 caractères et se terminer par $ ou #.");
            validateField(cin, cinexp, cinError, "Le CIN doit contenir exactement 8 chiffres.");
            validateField(email, emailExp, emailError, "L'adresse email est invalide.");

            if (!valid) event.preventDefault();
        });
    </script>
</body>
</html>
