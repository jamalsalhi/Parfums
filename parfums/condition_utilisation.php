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
    <h1>Conditions d'utilisation</h1>

<h2>1. Acceptation des conditions</h2>

<p>En utilisant le site web OMARKALITI ou en commandant un produit, vous reconnaissez avoir lu, compris et accepté l'intégralité des Conditions d'utilisation énoncées sur cette page et vous vous engagez à les respecter pleinement.</p>

<h2>2. Admissibilité</h2>

<p>Les utilisateurs doivent être âgés de 18 ans ou plus, ou utiliser le site web sous la supervision d'un parent ou tuteur.
    La boutique se réserve le droit de refuser ou d'annuler toute commande en cas de suspicion de violation des conditions ou d'utilisation abusive.
</p>



<h2>3. Informations client</h2>

<p>Le client est tenu de fournir des informations exactes et véridiques (nom, numéro de téléphone, adresse).
    Le client est entièrement responsable de toute erreur dans les informations de livraison.

L'utilisation de fausses informations ou l'usurpation d'identité sont interdites.
</p>



<h2>4. Commandes et confirmation</h2>

<p>La validation d'une commande ne vaut pas acceptation automatique et est soumise à confirmation par la boutique.

La boutique se réserve le droit d'annuler une commande s'il est impossible de contacter le client ou si la commande n'est pas confirmée.

Les commandes frauduleuses ou non sérieuses entraîneront l'exclusion de l'expéditeur de la boutique.</p>

<h2>5. Paiement à la livraison</h2>

<p>La boutique OMARKALITI fonctionne exclusivement avec le paiement à la livraison.

Le client est tenu de régler l'intégralité du montant de sa commande à la réception.

Tout refus de livraison après expédition est interdit, sauf motif légitime.

En cas de refus répétés, la boutique se réserve le droit de bloquer le compte client et de lui facturer les frais de livraison.</p>

<h2>6. Expédition et livraison</h2>

<p>La livraison est assurée uniquement dans les pays du Conseil de coopération du Golfe (CCG), à l'adresse indiquée par le client.

Le délai de livraison est de 48 heures, et peut exceptionnellement atteindre 72 heures.</p>

<h2>7. Politique de retour et d'échange</h2>

<p>Les retours et échanges sont possibles conformément à la politique de retour de la boutique.

Le produit doit être retourné dans son état d'origine et non utilisé.

Certains produits ne peuvent être retournés pour des raisons d'hygiène ou légales.</p>

<h2>8. Obligations du client</h2>

<p>Il est interdit au client de :

Passer des commandes fictives ou abusives.

Utiliser abusivement le service de paiement à la livraison.

Enfreindre les lois et réglementations applicables dans les pays du CCG.

Abuser de la boutique, de ses employés ou des transporteurs.</p>

<h2>9. Propriété intellectuelle</h2>

<p>L’ensemble du contenu affiché sur la boutique OMARKALITI (textes, images, logos, designs) est protégé par des droits de propriété intellectuelle et ne peut être copié ni utilisé sans autorisation préalable.</p>

<h2>10. Limitation de responsabilité</h2>

<p>La boutique décline toute responsabilité en cas de mauvaise utilisation des produits après réception.

Il appartient au client de choisir le produit approprié après avoir consulté sa description et ses spécifications.</p>

<h2>11. Modification des conditions d’utilisation</h2>

<p>OMARKALITI se réserve le droit de modifier les présentes conditions d’utilisation à tout moment et sans préavis. La poursuite de l’utilisation du site web vaut acceptation des modifications.</p>

<h2>12. Droit applicable</h2>

<p>Les présentes conditions générales sont régies et interprétées conformément au droit des pays membres du Conseil de coopération du Golfe (CCG). Les tribunaux compétents seront soumis à la juridiction compétente en cas de litige.</p>

<h2>13. Contact</h2>

<p>Pour toute question ou réclamation, veuillez contacter l'équipe OMARKALITI via les moyens de contact disponibles sur le site web.</p>
</div>
</body>
</html>


<?php
 include('file/footer.php');
?>