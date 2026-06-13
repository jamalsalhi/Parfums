<?php
 include('file/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>condition d'utilisation </title>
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
    margin: 200px auto 140px;
    padding: 50px;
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
    margin-bottom: 50px;
    letter-spacing: 2px;
    text-transform: uppercase;
    position: relative;
}

.conditions_container h1::after{
    content: "";
    position: absolute;
    width: 150px;
    height: 5px;
    background: linear-gradient(
    to right,
    #07ac61,
    rgb(172, 229, 172)
    );

    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 10px;
}

/* Section Titles */

.conditions_container h2{
    font-size: 26px;
    color: #07ac61;
    margin-top: 35px;
    margin-bottom: 15px;
    padding-left: 15px;
    border-left: 4px solid rgb(172, 229, 172);
    transition: 0.3s;
}

.conditions_container h2:hover{
    transform: translateX(8px);
    color: rgb(172, 229, 172);
}

/* Text */

.conditions_container p{
    color: #d8f5dd;
    font-size: 18px;
    line-height: 2;
    text-align: justify;
    margin-bottom: 20px;
    white-space: pre-line;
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
        font-size: 30px;
    }

    .conditions_container h2{
        font-size: 21px;
    }

    .conditions_container p{
        font-size: 16px;
        line-height: 1.9;
    }
}
</style>
<body>
    <div class="conditions_container">

<h2>Numéro de téléphone</h2>

<p>Adresse de livraison

Informations sur la commande et les produits

Toute information que le client nous communique volontairement lorsqu'il nous contacte
</p>

<h2>2. Utilisation de vos informations
</h2>
<p>Vos données sont utilisées exclusivement aux fins suivantes :

Traitement et confirmation des commandes

Expédition et livraison des produits

Communication avec les clients concernant leurs commandes

Amélioration de la qualité de nos services

Respect des obligations légales et réglementaires

❗ Vos données ne sont utilisées à aucune fin illégale ou non divulguée.</p>

<h2>3. Protection des données</h2>

<p>Nous nous engageons à prendre toutes les mesures techniques et organisationnelles nécessaires pour protéger vos données.

Vos informations sont traitées avec la plus grande confidentialité et leur accès est strictement limité au personnel autorisé.

Tout accès, modification ou divulgation non autorisés de vos données est interdit.</p>

<h2>4. Partage d'informations avec des tiers</h2>

<p>Nous ne vendons, ne louons ni ne partageons vos données avec des tiers.

Certaines informations peuvent être partagées avec les transporteurs uniquement dans le but d'assurer la livraison des commandes.

Ce partage est limité à ce qui est nécessaire à la fourniture du service.</p>

<h2>5. Cookies</h2>

<p>OMARKALITI peut utiliser des cookies pour améliorer l'expérience utilisateur, sans collecter aucune information personnelle sensible.</p>

<h2>6. Paiement à la livraison</h2>

<p>OMARKALITI fonctionnant sur le principe du paiement à la livraison, nous ne collectons ni ne conservons aucune information bancaire ou relative aux cartes de paiement.</p>

<h2>7. Droits du client</h2>

<p>Les clients ont le droit de :

Demander à connaître les données que nous détenons les concernant

Demander la rectification ou la mise à jour de leurs données

Demander la suppression de leurs données lorsqu'ils cessent d'utiliser la boutique, sauf si la loi l'interdit
</p>
<h2>8. Conservation des données
</h2>
<p>Nous conservons les données clients uniquement pendant la durée nécessaire au traitement des commandes ou à des fins légales et réglementaires, après quoi elles sont supprimées ou stockées en toute sécurité.</p>

<h2>9. Modifications de la politique de confidentialité</h2>

<p>OMARKALITI se réserve le droit de modifier la présente politique de confidentialité à tout moment. La poursuite de l'utilisation du site web vaut acceptation des nouvelles modifications.
</p>
<h2>10. Droit applicable</h2>

<p>La présente politique est soumise aux lois et réglementations des pays membres du Conseil de coopération du Golfe (CCG).
</p>
<h1>11. Contact</h1>
<p>Pour toute question relative à la présente politique de confidentialité, les clients peuvent nous contacter via les canaux de contact disponibles en boutique OMARKALITI.</p>
 </div>

<?php
 include('file/footer.php');
?>