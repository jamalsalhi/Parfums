<?php

include '../include/connscted.php';

if(isset($_POST['Id'])){

    $Id = $_POST['Id'];

    $delete = mysqli_query($conn ,
    "DELETE FROM Section WHERE id_section = '$Id'");

    if($delete){

        header("Location: Adminpanel.php");
        exit();

    }

}
?>