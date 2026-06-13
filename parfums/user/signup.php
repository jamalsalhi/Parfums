<?php
session_start();
include('../include/connscted.php');

if(isset($_SESSION['client_id'])){
    header('location:../index.php');
    exit;
}

if(isset($_POST['signup'])){

    $nom_client = mysqli_real_escape_string($conn , $_POST['nom_client']);
    $email_client = mysqli_real_escape_string($conn , $_POST['email_client']);
    $mdp_client = mysqli_real_escape_string($conn , $_POST['mdp_client']);

    // Vérifier email
    $check_query = "SELECT * FROM client WHERE Email_client='$email_client'";

    $result = mysqli_query($conn , $check_query);

    if(mysqli_num_rows($result) > 0){

        echo '<script>
        showToast("Cet email existe déjà", "error");
        </script>';

    }else{

        $insert_query = "INSERT INTO client
        (nom_client, Email_client, Mdp_client)

        VALUES

        ('$nom_client','$email_client','$mdp_client')";

        $insert_result = mysqli_query($conn , $insert_query);

        if($insert_result){
            header('location:login.php');
            exit;

        }else{

            die(mysqli_error($conn));

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>se conncter</title>
</head>
<style>
    body{
    margin: 0;
    padding: 0;
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    background:
    linear-gradient(
    135deg,
    #121416,
    #1b1f1d,
    #121416
    );

    font-family: Arial, sans-serif;

    overflow: hidden;
    position: relative;
}

/* Background Animation */

body::before{
    content: "";
    position: absolute;

    width: 500px;
    height: 500px;

    background:
    radial-gradient(circle,#07ac61,transparent 70%);

    top: -180px;
    left: -120px;

    filter: blur(90px);

    opacity: 0.35;

    animation:
    moveGlow 8s infinite alternate ease-in-out;

    z-index: -1;
}

body::after{
    content: "";
    position: absolute;

    width: 450px;
    height: 450px;

    background:
    radial-gradient(circle,rgb(172,229,172),transparent 70%);

    bottom: -180px;
    right: -100px;

    filter: blur(90px);

    opacity: 0.25;

    animation:
    moveGlow2 10s infinite alternate ease-in-out;

    z-index: -1;
}

@keyframes moveGlow{

    0%{
        transform: translate(0,0) scale(1);
    }

    100%{
        transform: translate(70px,40px) scale(1.15);
    }
}

@keyframes moveGlow2{

    0%{
        transform: translate(0,0) scale(1);
    }

    100%{
        transform: translate(-60px,-30px) scale(1.1);
    }
}

/* Container */

.user-container{

    width: 400px;

    padding: 45px;

    border-radius: 30px;

    background:
    rgba(7,172,97,0.05);

    backdrop-filter: blur(16px);

    border:
    1px solid rgba(172,229,172,0.15);

    box-shadow:
    0 15px 40px rgba(7,172,97,0.15);

    animation:
    floatCard 5s infinite ease-in-out;

    transition: 0.5s;
}

.user-container:hover{

    transform:
    rotateY(4deg)
    rotateX(4deg)
    scale(1.02);

    box-shadow:
    0 20px 50px rgba(7,172,97,0.25);
}

/* Title */

.user-container h2{

    text-align: center;

    color: rgb(172,229,172);

    margin-bottom: 35px;

    font-size: 30px;

    text-transform: uppercase;

    letter-spacing: 2px;

    position: relative;
}

.user-container h2::after{

    content: "";

    position: absolute;

    width: 120px;
    height: 4px;

    background:
    linear-gradient(
    to right,
    #07ac61,
    rgb(172,229,172)
    );

    bottom: -12px;
    left: 50%;

    transform: translateX(-50%);

    border-radius: 10px;
}

/* Form */

form{
    display: flex;
    flex-direction: column;
}

/* Inputs */

.input-signup{
    margin-bottom: 22px;
}

.input-signup input{

    width: 100%;

    padding: 16px;

    border: none;
    outline: none;

    border-radius: 15px;

    background:
    rgba(255,255,255,0.05);

    border:
    1px solid rgba(172,229,172,0.12);

    color: white;

    font-size: 15px;

    transition: 0.35s;

    box-sizing: border-box;
}

.input-signup input::placeholder{
    color: rgba(255,255,255,0.5);
}

.input-signup input:focus{

    border-color: #07ac61;

    box-shadow:
    0 0 15px rgba(7,172,97,0.35);

    transform: scale(1.02);
}

/* Button */

.btn{

    padding: 15px;

    border: none;

    border-radius: 16px;

    cursor: pointer;

    background:
    linear-gradient(
    135deg,
    #07ac61,
    rgb(172,229,172)
    );

    color: #121416;

    font-size: 16px;

    font-weight: bold;

    letter-spacing: 1px;

    transition: 0.4s ease;

    box-shadow:
    0 8px 20px rgba(7,172,97,0.25);
}

.btn:hover{

    transform:
    translateY(-4px)
    scale(1.03);

    box-shadow:
    0 12px 25px rgba(7,172,97,0.4);
}

/* Footer */

.footer{
    margin-top: 25px;
    text-align: center;
}

.footer p{
    color: #d8f5dd;
    font-size: 15px;
}

.footer a{

    color: rgb(172,229,172);

    text-decoration: none;

    font-weight: bold;

    transition: 0.3s;
}

.footer a:hover{
    color: #07ac61;
    text-shadow: 0 0 10px #07ac61;
}

/* Floating Animation */

@keyframes floatCard{

    0%{
        transform: translateY(0px);
    }

    50%{
        transform: translateY(-8px);
    }

    100%{
        transform: translateY(0px);
    }
}

/* Responsive */

@media(max-width:500px){

    .user-container{
        width: 90%;
        padding: 30px;
    }

    .user-container h2{
        font-size: 26px;
    }
}
</style>
<body>
    <div class="user-container">
        <h2>nouvelle connexion</h2>
      <form action="signup.php" method="post">

    <div class="input-signup">
        <input
        type="text"
        name="nom_client"
        placeholder="Saisissez votre nom d'utilisateur"
        required>
    </div>

    <div class="input-signup">
        <input
        type="email"
        name="email_client"
        placeholder="Saisissez votre adresse email"
        required>
    </div>

    <div class="input-signup">
        <input
        type="password"
        name="mdp_client"
        placeholder="Saisissez le code secret"
        required>
    </div>

   <button type="submit" name="signup" class="btn">
Inscrivez-vous
</button>
</form>

        <div class="footer">
            <p>Vous avez déjà un compte? <a href="login.php">entrer</a></p>
        </div>
    </div>
</body>
</html>