<?php
$erreurs = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "project_bd");
    if ($conn->connect_error) die("Erreur connexion : " . $conn->connect_error);

    // Récupération des données
    $nom_asso = trim($_POST['nom_association']);
    $nom = trim($_POST['nom_responsable']);
    $prenom = trim($_POST['prenom_responsable']);
    $cin = trim($_POST['cin']);
    $email = trim($_POST['email']);
    $adresse_asso = trim($_POST['adresse']);
    $id_fiscal = trim($_POST['id_fiscal']);
    $pseudo = trim($_POST['pseudo']);
    $password = trim($_POST['password']);

    // Validation
    if (!preg_match("/^[0-9]{8}$/", $cin)) $erreurs[] = "CIN invalide.";
    //if (!preg_match("/^\$[A-Z]{3}[0-9]{2}$/", $id_fiscal)) $erreurs[] = "Identifiant fiscal invalide.";
    if (!preg_match("/^[a-zA-Z]+$/", $pseudo)) $erreurs[] = "Pseudo invalide.";
    if (!preg_match("/^[a-zA-Z0-9]{7,}[\$#]$/", $password)) $erreurs[] = "Mot de passe invalide.";
    if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email))  $erreurs[] = "Email invalide.";

    // Upload logo
    $logo_path = ""; //initialisation du path 
    if ($_FILES['logo']['error'] == 0) { //tbath maghir err
        $logo_name = basename($_FILES['logo']['name']); //recuper nom mtaa fichier sans le chemin 
        $logo_tmp = $_FILES['logo']['tmp_name']; //chemin temp win l fichier stocke deja 
        $upload_dir = "logos/"; 
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true); //0777 (lecture, écriture et exécution pour tous) true : cree les dossier parents ken mfmech
        $logo_path = $upload_dir . $logo_name; // concatenation bch yatik chemin complet  "logos/logo.png"
        move_uploaded_file($logo_tmp, $logo_path); // nbdlou chemin temp bl chemin jdid 
    }
    $result = $conn->query("SELECT * FROM charity_owners WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $erreurs[] = "L'email est déjà utilisé.";
    }

    if (empty($erreurs)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO charity_owners (nom, prenom, cin, email, nom_association, adresse_association, identifiant_fiscal, logo, pseudo, mot_de_passe)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            //? est un place holder temporary qui sera changé 
            //stmt statment object 
        $stmt->bind_param("ssssssssss", $nom, $prenom, $cin, $email, $nom_asso, $adresse_asso, $id_fiscal, $logo_path, $pseudo, $password_hash);

        if ($stmt->execute()) {
            $success = "Inscription réussie !";
            session_start();
            $_SESSION['id'] = $stmt->insert_id;
            header("Location: profile.php"); // Redirection vers ajout_projet.html
            exit(); // Important : arrêter l'exécution du script après la redirection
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
    <title>Inscription Association</title>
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
    <h2 class="text-center" style="color: #5e2a3a;">Inscription Association</h2>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <?php foreach ($erreurs as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form id="registerform" method="post" enctype="multipart/form-data" action="">
        <div class="mb-3">
            <label class="form-label">Nom de l'Association</label>
            <input type="text" class="form-control" name="nom_association" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nom du Responsable</label>
            <input type="text" class="form-control" name="nom_responsable" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom du Responsable</label>
            <input type="text" class="form-control" name="prenom_responsable" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Numéro CIN</label>
            <input type="text" class="form-control" id="cin" name="cin" required maxlength="8">
            <div class="error-message" id="cin-error"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email"  required>
            <div class="error-message" id="email-error"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Adresse de l'Association</label>
            <input type="text" class="form-control" name="adresse" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Identifiant Fiscal</label>
            <input type="text" class="form-control" id="id_fiscal" name="id_fiscal" required placeholder="$ABC12">
            <div class="error-message" id="idfiscal-error"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Logo de l'Association</label>
            <input type="file" class="form-control" name="logo" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pseudo</label>
            <input type="text" class="form-control" id="pseudo" name="pseudo" required>
            <div class="error-message" id="pseudo-error"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="password" name="password" required placeholder="8 caractères minimum, finissant par $ ou #">
            <div class="error-message" id="password-error"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmer le mot de passe</label>
            <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
            <div class="error-message" id="confirm-password-error"></div>
        </div>

        <button type="submit" class="btn w-100">S'inscrire</button>
        <div class="text-center mt-3">
            <p>Vous avez déjà un compte ? <a href="http://localhost/projet_js/login.php" style="color: #5e2a3a ;"><b>log in</b></a></p>
        </div>

    </form>
</div>

<script>
    document.getElementById("registerform").addEventListener("submit", function(event) {
        let valid = true;

        let cin = document.getElementById("cin").value;
        let idFiscal = document.getElementById("id_fiscal").value;
        let pseudo = document.getElementById("pseudo").value;
        let password = document.getElementById("password").value;
        let email = document.getElementById("email").value;

        let cinError = document.getElementById("cin-error");
        let idFiscalError = document.getElementById("idfiscal-error");
        let pseudoError = document.getElementById("pseudo-error");
        let passwordError = document.getElementById("password-error");
        let emailError = document.getElementById("email-error");

        let cinexp = /^[0-9]{8}$/;
        let idFiscalexp = /^\$[A-Z]{3}[0-9]{2}$/;
        let passwordexp = /^[a-zA-Z0-9]{7,}[\$#]$/;
        let pseudoexp = /^[a-zA-Z]+$/;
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

        validateField(cin, cinexp, cinError, "Le numéro CIN doit contenir exactement 8 chiffres.");
        validateField(idFiscal, idFiscalexp, idFiscalError, "Format incorrect (ex: $ABC12).");
        validateField(pseudo, pseudoexp, pseudoError, "Le pseudo doit contenir uniquement des lettres.");
        validateField(password, passwordexp, passwordError, "Mot de passe incorrect.");
        validateField(email, emailExp, emailError, "L'adresse email est invalide.");

        if (!valid) {
            event.preventDefault();
        }
    });
</script>
</body>
</html>
