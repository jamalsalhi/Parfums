<?php
include('file/header.php');
include('include/connscted.php');

if (!isset($_SESSION['client_id'])) {
    header('Location: user/login.php');
    exit;
}

$user_id = mysqli_real_escape_string($conn, $_SESSION['client_id']);
$query = "SELECT * FROM Commande WHERE user_id='$user_id' ORDER BY date_cmd DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container" style="padding: 40px;">
    <h1>Mes commandes</h1>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr style="background: #eee;">
            <th style="padding: 10px; border: 1px solid #ddd;">Image</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Produit</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Prix</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Date</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                <img src="<?php echo $row['img']; ?>" width="50">
            </td>
            <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['name']; ?></td>
            <td style="padding: 10px; border: 1px solid #ddd;">Dh <?php echo $row['price']; ?></td>
            <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['date_cmd']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include('file/footer.php'); ?>
