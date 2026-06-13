<?php
 include('file/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>politique d'echange et retour </title>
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
    max-width: 950px;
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

/* Main Title */

.conditions_container h1{
    text-align: center;
    font-size: 42px;
    color: rgb(172, 229, 172);
    margin-bottom: 45px;
    letter-spacing: 2px;
    text-transform: uppercase;
    position: relative;
}

.conditions_container h1::after{
    content: "";
    position: absolute;
    width: 160px;
    height: 4px;
    background: linear-gradient(
    to right,
    #07ac61,
    rgb(172, 229, 172)
    );

    bottom: -14px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 10px;
}

/* Paragraph */

.conditions_container p{
    color: #d8f5dd;
    font-size: 18px;
    line-height: 2.2;
    text-align: justify;
    white-space: pre-line;
}

/* Highlight each line */

.conditions_container p::first-line{
    color: #ffffff;
    font-weight: bold;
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
        margin: 100px auto;
    }

    .conditions_container h1{
        font-size: 28px;
    }

    .conditions_container p{
        font-size: 16px;
        line-height: 2;
    }
}
</style>
<body>
    <div class="conditions_container">

<h1>Politique de retour et d'échange</h1>

<p>- Les retours et les échanges sont des droits garantis pour tous nos clients et s'appliquent à tous les produits proposés dans notre boutique.

- Tous les produits proposés dans notre boutique sont soumis à la politique de retour et d'échange, conformément aux conditions générales énoncées sur cette page.

- Les retours et les échanges sont acceptés si le produit est dans son état et son emballage d'origine.

- Les retours sont acceptés dans un délai de trois (3) jours et les échanges dans un délai de sept (7) jours à compter de la date d'achat.

- Veuillez nous contacter via notre page « Nous contacter » ou par téléphone pour demander un retour ou un échange.

- Veuillez photographier le produit et nous envoyer la photo accompagnée de votre ville, de votre adresse et de votre numéro de commande afin que nous puissions le remplacer s'il est endommagé, défectueux ou ne fonctionne pas comme décrit.

- Nous ne sommes pas responsables des attentes du client concernant l'utilisation du produit qui ne sont pas mentionnées sur la page produit de notre site web.

- Une réduction de 30 % sera appliquée au prix initial du produit si le client ne le souhaite plus et que celui-ci est exempt de défauts ou de tout autre problème.</p>

</div>
</body>
</html>



<?php
 include('file/footer.php');
?>