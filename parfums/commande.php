<?php

include('include/connscted.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes des clients</title>
    
</head>
<style>
    body{
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background:
    linear-gradient(
    135deg,
    #121416,
    #1b1f1d,
    #121416
    );

    overflow-x: hidden;
    position: relative;
}

/* Background Glow */

body::before{
    content: "";
    position: fixed;
    width: 500px;
    height: 500px;
    background:
    radial-gradient(circle,#07ac61,transparent 70%);

    top: -180px;
    left: -150px;
    filter: blur(90px);
    opacity: 0.25;
    animation: moveGlow 8s infinite alternate ease-in-out;
    z-index: -1;
}

body::after{
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    background:
    radial-gradient(circle,rgb(172,229,172),transparent 70%);

    bottom: -180px;
    right: -120px;
    filter: blur(90px);
    opacity: 0.2;
    animation: moveGlow2 10s infinite alternate ease-in-out;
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

.sidebar_container{
    width: 96%;
    margin: 40px auto;
    padding: 25px;
    overflow-x: auto;
    border-radius: 30px;

    background: rgba(7,172,97,0.05);

    backdrop-filter: blur(14px);

    border: 1px solid rgba(172,229,172,0.12);

    box-shadow:
    0 10px 35px rgba(7,172,97,0.12);

    animation:
    floatContainer 5s infinite ease-in-out;
}

/* Table */

table{
    width: 100%;
    min-width: 1300px;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 20px;
}

/* Header */

table th{
    padding: 18px;
    background:
    linear-gradient(
    135deg,
    #07ac61,
    rgb(172,229,172)
    );

    color: #121416;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: bold;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* Data */

table td{
    padding: 18px;
    text-align: center;
    color: #d8f5dd;

    background:
    rgba(255,255,255,0.03);

    border-bottom:
    1px solid rgba(172,229,172,0.08);

    transition: 0.35s ease;
}

/* Hover */

table tr:hover td{
    background:
    rgba(7,172,97,0.08);

    transform: scale(1.005);
}

/* Images */

table td img{
    width: 75px;
    height: 75px;
    object-fit: cover;
    border-radius: 16px;

    border: 2px solid #07ac61;

    box-shadow:
    0 5px 20px rgba(7,172,97,0.25);

    transition: 0.4s;
}

table td img:hover{
    transform: scale(1.08) rotate(2deg);
}

/* Buttons */

table td button{
    border: none;
    padding: 11px 18px;
    border-radius: 14px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    transition: 0.35s ease;
}

/* Delete */

.delete_btn{
    background: crimson;
    color: white;

    box-shadow:
    0 5px 15px rgba(220,20,60,0.25);
}

.delete_btn:hover{
    transform:
    translateY(-4px)
    scale(1.05);

    background: rgb(170,0,40);

    box-shadow:
    0 8px 20px rgba(220,20,60,0.4);
}

/* Edit */

.edit_btn{
    background: #07ac61;
    color: white;

    box-shadow:
    0 5px 15px rgba(7,172,97,0.25);
}

.edit_btn:hover{
    background: rgb(172,229,172);
    color: #121416;

    transform:
    translateY(-4px)
    scale(1.05);

    box-shadow:
    0 8px 20px rgba(172,229,172,0.35);
}

/* Scrollbar */

.sidebar_container::-webkit-scrollbar{
    height: 10px;
}

.sidebar_container::-webkit-scrollbar-thumb{
    background: #07ac61;
    border-radius: 20px;
}

/* Floating Animation */

@keyframes floatContainer{

    0%{
        transform: translateY(0px);
    }

    50%{
        transform: translateY(-6px);
    }

    100%{
        transform: translateY(0px);
    }
}

/* Responsive */

@media(max-width:768px){

    .sidebar_container{
        width: 98%;
        padding: 12px;
    }

    table th,
    table td{
        padding: 12px;
        font-size: 13px;
    }

    table td img{
        width: 55px;
        height: 55px;
    }

    table td button{
        padding: 9px 14px;
        font-size: 12px;
    }
}
</style>

<body>

<div class="sidebar_container">

<table>

<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Nom produit</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Nom client</th>
    <th>Email</th>
    <th>Téléphone</th>
    <th>Adresse</th>
    <th>Date</th>
    <th>Supprimer</th>
</tr>

<?php

$query = "SELECT * FROM Commande ORDER BY id_commande DESC";

$result = mysqli_query($conn , $query);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>
<?php echo $row['id_commande']; ?>
</td>

<td>
<img
src="<?php echo $row['img']; ?>"
width="70">
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
Dh <?php echo $row['price']; ?>
</td>

<td>
<?php echo $row['quantite']; ?>
</td>

<td>
<?php echo $row['nom_client']; ?>
</td>

<td>
<?php echo $row['email_client']; ?>
</td>

<td>
<?php echo $row['n_tele_client']; ?>
</td>

<td>
<?php echo $row['adresse_client']; ?>
</td>

<td>
<?php echo $row['date_cmd']; ?>
</td>

<td>

<a href="delete_commande.php?id=<?php echo $row['id_commande']; ?>">

<button class="delete_btn">

Supprimer

</button>

</a>

</td>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>