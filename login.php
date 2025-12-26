<?php 
session_start();
$error = "";
$conn = new mysqli('localhost','root','','project_bd');  //$ c'est à dire que c'est une variable 
if ($conn -> connect_error){
    die("echec de la connexion: " .$conn->connect_error);
}
//verifier si le formulaire est soumis 
if ($_SERVER["REQUEST_METHOD"] == 'POST'){ //la methode http utilise pour envoyr la req (post envoyer au serveur via un formulaire)
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];

    //recuperer user avec ce pseudo 
    $sql = "select * from  charity_owners where pseudo = ?";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("s",$pseudo); 
    $stmt->execute();
    $result =$stmt->get_result();

    //verifier si user existe
    if ($result->num_rows >0){
        $row= $result->fetch_assoc(); //mehode  qui recupere une ligne des résultats dans un tableau 
    
        if (password_verify($password, $row['mot_de_passe'])){
            $_SESSION['pseudo'] = $row['pseudo'];
            $_SESSION['id'] = $row['id']; //maneha user connecte 
        
        header('location:profile.php');
        exit();
        }else{
            $erreur="mot de passe incorrect";
        }
    }else{
        $erreur="pseudo non trouvé ";
    }
}  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>log in</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 400px;
            background-color : white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0,0, 0.1);
            margin-top: 50px;
        }
        body{
            background-color: #5e2a3ac2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; 
            margin: 0;
            
        }
        .btn-primary{
            background-color: #5e2a3a;
            color: white;
            border-radius: 10px;
            border-color: #5e2a3a;
        }
        .btn-primary:hover{
            background-color: #dd939b;
            border-color: #dd939b;
        }
        .error {
            border: 2px solid red;
        }
        .error-message {
            color: red;
            font-size: 0.9em;
        }
    </style>

</head>
<body>
    <div class="container">
        <h2 class="text-center" style="color: #5e2a3a;">Log in</h2>
        <?php if (isset($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>
        <form id="loginform" method="post" action="login.php">
        <div class="mb-3">
            <label class="form-label">pseudo</label>
            <input type="text" class="form-control" id="pseudo" name="pseudo" required placeholder="uniquement des lettres">
            <div class="error-message" id="pseudo-error"></div>

        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="password" name="password" required placeholder="8 caractères minimum,finissant par $ ou #">
            <div class="error-message" id="password-error"></div>

        </div>
        <button type="submit" class="btn btn-primary w-100">log in</button>
        <div class="text-center mt-3">
            <p>Vous n'avez pas de compte ? <a href="inscription_association.php" style="color: #5e2a3a;"><b>s'inscrire</b></a></p>
        </div>
        </form>
    </div>
    <script>
    document.getElementById("loginform").addEventListener("submit",function(event){
        let isvalid =true;
        let pseudo=document.getElementById("pseudo").value;
        let password=document.getElementById("password").value;

        if (!/^[a-zA-Z]+$/.test(pseudo)){
            isvalid=false;
            document.getElementById("pseudo-error").textContent="le pseudo ne doit contenir que des lettres";
        }
        else {
            document.getElementById("pseudo-error").textContent = "";
        }

    // Vérification du mot de passe (minimum 8 caractères, finissant par $ ou #)
        if (!/^.{8,}([#$])$/.test(password)) {
            isvalid = false;
            document.getElementById("password-error").textContent = "Le mot de passe doit comporter au moins 8 caractères et finir par $ ou #.";
        } else {
            document.getElementById("password-error").textContent = "";
        }
        

    // Si une erreur est présente, empêcher l'envoi du formulaire
    if (!isvalid) {
        event.preventDefault();
    }
    });
</script>
</body>
</html>
