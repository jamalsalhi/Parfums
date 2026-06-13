<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    echo json_encode([]);
    exit;
}

include 'include/connscted.php';

$user_id = mysqli_real_escape_string($conn, $_SESSION['client_id']);

$query = "SELECT * FROM Panier WHERE user_id='$user_id'";

$result = mysqli_query($conn, $query);

$cart = [];

while($row = mysqli_fetch_assoc($result)){

    $cart[] = [
        "id" => $row["id_panier"],
        "name" => $row["Nom_prd"],
        "price" => $row["prix_actuel_prd"],
        "img" => $row["img_prd"],
        "quantity" => $row["quantite"]
    ];

}

echo json_encode($cart);
?>