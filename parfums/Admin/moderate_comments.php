<?php
session_start();
include('../include/connscted.php');

if (!isset($_SESSION['email_ad'])) {
    header('location:../index.php');
    exit;
}

// Handle actions
if (isset($_POST['action'])) {
    $id = (int)$_POST['id'];
    if ($_POST['action'] == 'approve') {
        $query = "UPDATE Commentaire SET status = 'approved' WHERE id_comt = '$id'";
    } else {
        $query = "DELETE FROM Commentaire WHERE id_comt = '$id'";
    }
    mysqli_query($conn, $query);
    header('location:moderate_comments.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Modération des commentaires</title>
</head>
<style>
    /* Using styles from Adminpanel.php for consistency */
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Cairo', sans-serif;}
    body{background: #121416; min-height:100vh; color:white;}
    .dashboard{display:flex; min-height:100vh;}
    .sidebar{width:280px; background:rgba(255,255,255,0.06); padding:30px 20px;}
    .sidebar h2{text-align:center; margin-bottom:40px; color:#f8d27a;}
    .sidebar ul{list-style:none;}
    .sidebar ul li{margin:22px 0;}
    .sidebar ul li a{text-decoration:none; color:#eee; font-size:19px; padding:12px 15px; display:block; border-radius:12px; transition:0.4s;}
    .sidebar ul li a:hover{background:linear-gradient(45deg,#d4af37,#f5d27a); color:#111;}
    .content{flex:1; padding:40px;}
    table{width:100%; border-collapse:collapse; border-radius:20px; background:rgba(255,255,255,0.06);}
    table th{background:rgba(212,175,55,0.15); color:#f8d27a; padding:18px;}
    table td{text-align:center; padding:20px; border-bottom:1px solid rgba(255,255,255,0.06);}
    .btn{border:none; padding:10px 15px; border-radius:10px; cursor:pointer; color:white; font-weight:bold;}
    .approve-btn{background:linear-gradient(45deg,#27ae60,#2ecc71);}
    .delete-btn{background:linear-gradient(45deg,#ff416c,#ff4b2b);}
</style>
<body>
<div class="dashboard">
    <div class="sidebar">
        <h2>ADMIN</h2>
        <ul>
            <li><a href="Adminpanel.php">Dashboard</a></li>
        </ul>
    </div>
    <div class="content">
        <h1>Modération des commentaires</h1>
        <table>
            <tr>
                <th>Produit ID</th>
                <th>Commentaire</th>
                <th>Action</th>
            </tr>
            <?php
            $query = "SELECT * FROM Commentaire WHERE status = 'pending'";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['product_id']; ?></td>
                <td><?php echo $row['contenu_comt']; ?></td>
                <td>
                    <form action="moderate_comments.php" method="POST" style="display:inline-block;">
                        <input type="hidden" name="id" value="<?php echo $row['id_comt']; ?>">
                        <button name="action" value="approve" class="btn approve-btn">Approuver</button>
                        <button name="action" value="delete" class="btn delete-btn">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
