<?php

include('../include/connscted.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>page de produits</title>
    <link rel="stylesheet" href="scal.css">
</head>
<style>
   *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    background: linear-gradient(135deg,#121416,rgb(172, 229, 172));
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
}

.sidebar_container{
    width: 100%;
    overflow-x: auto;
}

table{
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

th{
    background: #07ac61;
    color: white;
    padding: 18px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 15px;
    border-bottom: 2px solid white;
}

td{
    padding: 18px;
    text-align: center;
    background: rgba(255,255,255,0.85);
    color: #222;
    font-weight: 600;
    transition: 0.3s;
}

tr:hover td{
    background: rgb(172, 229, 172);
    transform: scale(1.01);
}

tr{
    transition: 0.4s;
}

.delete{
    padding: 12px 22px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    color: white;
    background: linear-gradient(145deg,#07ac61,#0ed67a);
    
    /* 3D effect */
    box-shadow: 
    0 6px 0 #05874b,
    0 10px 15px rgba(0,0,0,0.25);

    transition: all 0.25s ease;
    
    transform: perspective(500px) rotateX(0deg);
}

.delete:hover{
    transform: perspective(500px) rotateX(15deg) translateY(-5px) scale(1.05);
    
    box-shadow:
    0 10px 0 #05874b,
    0 18px 20px rgba(0,0,0,0.3);

    background: linear-gradient(145deg,#09c56f,#07ac61);
}

.delete:active{
    transform: translateY(4px);

    box-shadow:
    0 2px 0 #05874b,
    0 5px 10px rgba(0,0,0,0.2);
}

a{
    text-decoration: none;
}
.sidebar_container table img{
    width: 50px;
    height: 50px;
}

/* Responsive */

@media(max-width:900px){

    table{
        min-width: 900px;
    }

}
</style>
<body>
   <?php
// SUPPRIMER

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = "DELETE FROM Produit WHERE id_produit='$id'";

    $delet = mysqli_query($conn,$query);

    if($delet){

        echo '<script>showToast("Le produit est supprimé", "success");</script>';

    }else{

        echo '<script>showToast("Le produit n\'est pas supprimé", "error");</script>';

    }
}
?>
    <div class="sidebar_container">
        <table>

    <tr>
        <th>Numéro de produit</th>
        <th>image</th>
        <th>Titre</th>
        <th>Prix</th>
        <th>old_price</th>
        <th>Tailles</th>
        <th>Marque</th>
        <th>Sections</th>
        <th>Détails du produit</th>
        <th>Supprimer</th>
        <th>Modifier</th>
        
    </tr>
    <?php
    $query="SELECT * FROM Produit";
    $result=mysqli_query($conn,$query);
    while($row=mysqli_fetch_assoc($result)){

    
    ?>
    <tr>
        <td><?php echo $row['id_produit'];?></td>

        <td><img src="../uploads/img//<?php echo $row['img_prd'];?>"></td>
        <td><?php echo $row['nom_prd'];?></td>
        <td><?php echo $row['prix_actuel'];?></td>
        <td><?php echo $row['ancien_prix'];?></td>
        <td><?php echo $row['taille_prd'];?></td>
        <td><?php echo $row['Marque_prd'];?></td>
        <td><?php echo $row['section_prd'];?></td>
        <td><?php echo $row['Dscription_prd'];?></td>
        <td><a href="product.php?id=<?php echo $row['id_produit'];?>"><button class="delete"type="submit">Supprimer</button></a></td>
        <td><a href="update.php?id=<?php echo $row['id_produit'];?>"><button class="delete"type="UPDAT">Modifier</button></a></td>
    </tr>

    </div>
    <?php
       }
     ?>
</table>
</body>
</html>