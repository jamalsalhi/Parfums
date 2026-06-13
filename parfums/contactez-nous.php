<?php
 include('file/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contactez-nous </title>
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
    max-width: 750px;
    margin: 200px auto 50px;
    padding: 50px;
    border-radius: 30px;
    background: rgba(7, 172, 97, 0.05);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(172, 229, 172, 0.12);
    box-shadow: 0 10px 30px rgba(7, 172, 97, 0.12);
    transition: 0.5s ease;
    animation: floatCard 5s infinite ease-in-out;
    text-align: center;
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
    font-size: 40px;
    color: rgb(172, 229, 172);
    margin-bottom: 40px;
    letter-spacing: 2px;
    text-transform: uppercase;
    position: relative;
}

.conditions_container h2::after{
    content: "";
    position: absolute;
    width: 120px;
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

/* Text */

.conditions_container p{
    color: #d8f5dd;
    font-size: 20px;
    line-height: 2;
    margin-bottom: 25px;
}

/* Links */

.conditions_container a{
    color: #07ac61;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    position: relative;
}

.conditions_container a:hover{
    color: rgb(172, 229, 172);
    text-shadow: 0 0 10px rgba(172, 229, 172, 0.7);
}

.conditions_container a::after{
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    left: 0;
    bottom: -4px;
    background: rgb(172, 229, 172);
    transition: 0.4s;
}

.conditions_container a:hover::after{
    width: 100%;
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
        width: 92%;
        padding: 30px 20px;
        margin: 120px auto;
    }

    .conditions_container h2{
        font-size: 28px;
    }

    .conditions_container p{
        font-size: 16px;
        line-height: 1.8;
    }
}
</style>
<body>
   <div class="conditions_container">

    <h2>Contactez-nous</h2>

    <p>
        Écrivez-nous à :
        <a href="mailto:omarkaliti783@gmail.com">
            omarkaliti783@gmail.com
        </a>
    </p>

    <p>
        Ou contactez-nous par WhatsApp au :
        <a href="https://wa.me/212637670911">
            +212637670911
        </a>
    </p>

    <p>
        Nous serons ravis de vous répondre.
    </p>

</div>

<?php
 include('file/footer.php');
?>