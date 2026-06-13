<?php
session_start();

if (!isset(    $_SESSION['client_id'])) {
    echo '<script>
    alert("Veuillez vous connecter pour passer commande");
    window.location.href="user/login.php";
    </script>';
    exit;
}

include('file/header.php');
include('include/connscted.php');

$uid = mysqli_real_escape_string($conn,     $_SESSION['client_id']);
$user_query = "SELECT nom_client, Email_client FROM client WHERE id_client='$uid'";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);
$user_nom = $user_data['nom_client'];
$user_email = $user_data['Email_client'];

if(isset($_POST['acheter'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $adresse = mysqli_real_escape_string($conn, $_POST['adresse']);
    $telephone = mysqli_real_escape_string($conn, $_POST['telephone']);
    $mode_paiement = mysqli_real_escape_string($conn, $_POST['mode_paiement'] ?? 'COD');
    
    // Simulate processing - do nothing with fake sensitive data
    
    $user_id = mysqli_real_escape_string($conn,     $_SESSION['client_id']);
    $query_cart = "SELECT * FROM Panier WHERE user_id='$user_id'";
    $result_cart = mysqli_query($conn , $query_cart);

    while($product = mysqli_fetch_assoc($result_cart)){

        $name = mysqli_real_escape_string($conn, $product['Nom_prd']);
        $price = mysqli_real_escape_string($conn, $product['prix_actuel_prd']);
        $img = mysqli_real_escape_string($conn, $product['img_prd']);
        $quantite = mysqli_real_escape_string($conn, $product['quantite']);

        $query = "INSERT INTO Commande
        (user_id, name, img, price, nom_client, email_client, n_tele_client, adresse_client, payment_method, quantite, date_cmd)
        VALUES
        ('$user_id', '$name','$img','$price','$nom','$email','$telephone','$adresse','$mode_paiement','$quantite',NOW())";

        mysqli_query($conn , $query);
    }

    mysqli_query($conn , "DELETE FROM Panier WHERE user_id='$user_id'");

    echo "<script>
    showToast('Commande envoyée avec succès via $mode_paiement.', 'success');
    setTimeout(() => window.location.href='index.php', 1500);
    </script>";
}
?>

<style>
.payment-fields {
    padding: 15px;
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-top: 10px;
}
.payment-fields label {
    display: block;
    margin-top: 10px;
    font-size: 14px;
    color: #333;
}
.payment-fields input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}
</style>

<section class="checkout">

<form action="" method="POST" id="checkoutForm">

<div class="container">

<div class="ordersummary">

<h1>Paiement</h1>

<div class="items" id="checkout_items">

<?php

$user_id = mysqli_real_escape_string($conn,     $_SESSION['client_id']);
$query = "SELECT * FROM Panier WHERE user_id='$user_id'";
$result = mysqli_query($conn , $query);

$total = 0;

while($row = mysqli_fetch_assoc($result)){

$total_price = $row['prix_actuel_prd'] * $row['quantite'];
$total += $total_price;

?>

<div class="item_cart">

<img
src="<?php echo $row['img_prd']; ?>"
width="100">

<h3><?php echo $row['Nom_prd']; ?></h3>

<p>Dh <?php echo $total_price; ?></p>

<p>Quantité : <?php echo $row['quantite']; ?></p>

</div>

<?php } ?>

</div>

<div class="bottom_summary">

<div class="shop_table">
<p>SubTotal:</p>
<span>Dh <?php echo $total; ?></span>
</div>

<div class="shop_table">
<p>Livraison:</p>
<span>Dh20</span>
</div>

<div class="shop_table">
<p>Total:</p>
<span>Dh <?php echo $total + 20; ?></span>
</div>

<div class="mode_paiement">
<h3>Mode de paiement</h3>
<label><input type="radio" name="mode_paiement" value="COD" checked onclick="togglePaymentFields()"> Paiement à la livraison</label>
<label><input type="radio" name="mode_paiement" value="PayPal" onclick="togglePaymentFields()"> PayPal</label>
<label><input type="radio" name="mode_paiement" value="CreditCard" onclick="togglePaymentFields()"> Carte bancaire</label>
</div>

<div id="paypalFields" class="payment-fields" style="display:none;">
    <label>Email PayPal</label>
    <input type="email" name="paypal_email" placeholder="email@example.com">
    <label>Mot de passe (Simulé)</label>
    <input type="password" name="paypal_pass" placeholder="••••••••">
</div>

<div id="cardFields" class="payment-fields" style="display:none;">
    <label>Numéro de carte</label>
    <input type="text" name="card_number" placeholder="0000 0000 0000 0000">
    <label>Date d'expiration</label>
    <input type="text" name="card_expiry" placeholder="MM/YY">
    <label>CVV</label>
    <input type="text" name="card_cvv" placeholder="123">
    <label>Mot de passe (Simulé)</label>
    <input type="password" name="card_pass" placeholder="••••••••">
</div>

<script>
function togglePaymentFields() {
    let method = document.querySelector('input[name="mode_paiement"]:checked').value;
    document.getElementById('paypalFields').style.display = (method === 'PayPal') ? 'block' : 'none';
    document.getElementById('cardFields').style.display = (method === 'CreditCard') ? 'block' : 'none';
    
    // Set required based on visibility
    document.querySelector('input[name="paypal_email"]').required = (method === 'PayPal');
    document.querySelector('input[name="paypal_pass"]').required = (method === 'PayPal');
    document.querySelectorAll('#cardFields input').forEach(input => input.required = (method === 'CreditCard'));
}
</script>

<div class="button_div">

<button type="submit" name="acheter">
CONFIRMER LA COMMANDE
</button>

</div>

</div>

</div>

<div class="input_info">

<div class="address">

<h2>Saisir vos informations</h2>

<div class="inputs">

<input type="hidden" name="email" value="<?php echo $user_email; ?>">
<input type="hidden" name="nom" value="<?php echo $user_nom; ?>">

<label>Adresse</label>

<input
type="text"
name="adresse"
placeholder="Entrer votre adresse"
required>

<label>Téléphone</label>

<input
type="text"
name="telephone"
placeholder="Entrer votre téléphone"
required>

</div>

</div>

</div>

</div>

</form>

</section>

<?php
include('file/footer.php');
?>
