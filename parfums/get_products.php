<?php
include 'include/connscted.php';

$query = "SELECT * FROM Produit";

$result = mysqli_query($conn, $query);

$products = [];

while($row = mysqli_fetch_assoc($result)){

    $products[] = $row;

}

header('Content-Type: application/json');

echo json_encode($products);
?>