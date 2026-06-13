<?php

include('include/connscted.php');

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = "DELETE FROM Commande WHERE id_commande='$id'";

    $result = mysqli_query($conn , $query);

    if($result){

        header("Location: commande.php");

    }else{

        echo "Erreur : " . mysqli_error($conn);
    }
}

?>