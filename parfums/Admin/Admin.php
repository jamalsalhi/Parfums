<?php
session_start();
include('../include/connscted.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Admin</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     <?php include('../file/toast.php'); ?>
</head>
<style>
   body{
    margin: 0;
    padding: 0;
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    font-family: Arial, sans-serif;

    background:
    linear-gradient(
    135deg,
    #121416,
    #1b1f1d,
    #121416
    );

    overflow: hidden;
    position: relative;
}

/* Background Glow */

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

.container{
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

.container:hover{

    transform:
    rotateY(4deg)
    rotateX(4deg)
    scale(1.02);

    box-shadow:
    0 20px 50px rgba(7,172,97,0.25);
}

/* Title */

.container h1{
    text-align: center;
    color: rgb(172,229,172);

    margin-bottom: 35px;

    font-size: 38px;

    letter-spacing: 2px;

    text-transform: uppercase;

    position: relative;
}

.container h1::after{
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

/* Labels */

form label{
    color: #d8f5dd;

    margin-bottom: 8px;

    font-size: 15px;

    font-weight: bold;

    letter-spacing: 1px;
}

/* Inputs */

form input{
    padding: 15px;

    margin-bottom: 22px;

    border: none;
    outline: none;

    border-radius: 14px;

    background:
    rgba(255,255,255,0.05);

    border:
    1px solid rgba(172,229,172,0.12);

    color: white;

    font-size: 15px;

    transition: 0.35s;
}

form input::placeholder{
    color: rgba(255,255,255,0.5);
}

form input:focus{

    border-color: #07ac61;

    box-shadow:
    0 0 15px rgba(7,172,97,0.35);

    transform: scale(1.02);
}

/* Button */

form button{
    padding: 15px;

    border: none;
    cursor: pointer;

    border-radius: 16px;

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

form button:hover{

    transform:
    translateY(-4px)
    scale(1.03);

    box-shadow:
    0 12px 25px rgba(7,172,97,0.4);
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

    .container{
        width: 90%;
        padding: 30px;
    }

    .container h1{
        font-size: 28px;
    }
}
</style>
<body>
     <main><?php





$ADemail = $_POST['email'] ?? '';
$ADpassword = $_POST['password'] ?? '';

if($_SERVER['REQUEST_METHOD'] == "POST"){

    if(empty($ADemail) || empty($ADpassword)){

        echo '<script>
        showToast("Veuillez saisir votre email et votre mot de passe", "error");
        </script>';

    }else{

        $query = "SELECT * FROM admin
                  WHERE email_ad='$ADemail'
                  AND mdp_ad='$ADpassword'";

        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) == 1){

            $row = mysqli_fetch_assoc($result);

            $_SESSION['id_ad'] = $row['id_ad'];
            $_SESSION['email_ad'] = $row['email_ad'];

            echo '<script>
            showToast("Bienvenue administrateur", "success");
            window.location.href="Adminpanel.php";
            </script>';
            exit();

        }else{

            echo '<script>
            showToast("Email ou mot de passe incorrect", "error");
            setTimeout(() => window.location.href="Admin.php", 1500);
            </script>';
            exit();

        }
    }
}
?>

          <div class="container">
               <h1>Se connecter</h1>
               <form action="Admin.php" method="post">
                    <label for="em">Email</label>
                    <input type="email" name="email" id="em" placeholder="Email"required>

                    <label for="pass">password</label>
                    <input type="password" name="password" id="pass" placeholder="password" required>
                    <br>
                    <button type="submit" name="add">Se connecter</button>
               </form>
          </div>

     </main>
</body>
</html>