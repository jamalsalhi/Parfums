<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    exit;
}

include 'include/connscted.php';

$id = mysqli_real_escape_string($conn, $_POST['index']);
$user_id = mysqli_real_escape_string($conn, $_SESSION['client_id']);

$query = "UPDATE Panier
SET quantite = quantite - 1
WHERE id_panier = '$id' AND user_id = '$user_id' AND quantite > 1";

mysqli_query($conn, $query);
?>