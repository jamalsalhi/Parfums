<?php
 include('file/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expidition et livraison</title>
</head>
<style>
body{
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg,#121416,#1b1f1d,#121416);
    font-family: Arial, sans-serif;
    position: relative;
    overflow-x: hidden;
}

/* Background Animation */

body::before{
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    background: radial-gradient(circle,#07ac61,transparent 70%);
    top: -150px;
    left: -120px;
    filter: blur(90px);
    opacity: 0.35;
    animation: moveGlow 8s infinite alternate ease-in-out;
    z-index: -1;
}

body::after{
    content: "";
    position: fixed;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle,rgb(172, 229, 172),transparent 70%);
    bottom: -150px;
    right: -100px;
    filter: blur(90px);
    opacity: 0.25;
    animation: moveGlow2 10s infinite alternate ease-in-out;
    z-index: -1;
}

@keyframes moveGlow{

    0%{
        transform: translate(0,0) scale(1);
    }

    100%{
        transform: translate(60px,35px) scale(1.15);
    }
}

@keyframes moveGlow2{

    0%{
        transform: translate(0,0) scale(1);
    }

    100%{
        transform: translate(-50px,-30px) scale(1.1);
    }
}

/* Container */

.conditions_container{
    width: 90%;
    max-width: 900px;
    margin: 250px auto 140px;
    padding: 45px;
    border-radius: 30px;
    background: rgba(7, 172, 97, 0.05);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(172, 229, 172, 0.12);
    box-shadow: 0 10px 30px rgba(7, 172, 97, 0.12);
    transform-style: preserve-3d;
    transition: 0.5s ease;
    animation: floatCard 5s infinite ease-in-out;
}

.conditions_container:hover{
    transform:
    rotateY(4deg)
    rotateX(4deg)
    scale(1.01);

    box-shadow:
    0 18px 45px rgba(7, 172, 97, 0.18);
}

/* Title */

.conditions_container h2{
    text-align: center;
    font-size: 40px;
    color: rgb(172, 229, 172);
    margin-bottom: 35px;
    letter-spacing: 2px;
    text-transform: uppercase;
    position: relative;
}

.conditions_container h2::after{
    content: "";
    position: absolute;
    width: 130px;
    height: 4px;
    background: linear-gradient(
    to right,
    #07ac61,
    rgb(172, 229, 172)
    );

    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 10px;
}

/* Text */

.conditions_container p{
    color: #d8f5dd;
    font-size: 19px;
    line-height: 2.1;
    text-align: justify;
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

@media(max-width:768px){

    .conditions_container{
        padding: 25px;
        width: 92%;
        margin: 120px auto;
    }

    .conditions_container h2{
        font-size: 28px;
    }

    .conditions_container p{
        font-size: 16px;
        line-height: 1.9;
    }
}
</style>
<body>
    <div class="conditions_container">

<h2>Expidition et livraison</h2>

<p>L’expérience d’acquérir un parfum de luxe ne serait pas complète sans un service
 de livraison à la hauteur de l’élégance de nos produits. C’est pourquoi nous
  veillons à un emballage raffiné et sécurisé, garantissant l’arrivée de votre parfum 
  français authentique dans les meilleures conditions,
 avec une livraison rapide et fiable jusqu’à votre porte, où que vous soyez.</p>
</div>
</body>
</html>

<?php
 include('file/footer.php');
?>



