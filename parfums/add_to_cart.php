<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    exit;
}

include 'include/connscted.php';

$id = mysqli_real_escape_string($conn, $_POST['id']);
$user_id = mysqli_real_escape_string($conn, $_SESSION['client_id']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$price = mysqli_real_escape_string($conn, $_POST['price']);
$img = mysqli_real_escape_string($conn, $_POST['img']);

$check_query = "SELECT * FROM Panier WHERE id_panier = '$id' AND user_id = '$user_id'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    $query = "UPDATE Panier SET quantite = quantite + 1 WHERE id_panier = '$id' AND user_id = '$user_id'";
} else {
    $query = "INSERT INTO Panier (id_panier, user_id, Nom_prd, prix_actuel_prd, img_prd, quantite) VALUES ('$id', '$user_id', '$name', '$price', '$img', 1)";
}

mysqli_query($conn, $query);
?>