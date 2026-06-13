<?php
session_start();
include('../include/connscted.php');

if(!isset($_SESSION['email_ad'])){ 
    header('location:../index.php');
    exit();
}

if(isset($_POST['secadd'])){
    $sectionname = $_POST['sectionname'] ?? '';
    if(empty($sectionname)){
        $_SESSION['toast'] = ['message' => 'Le champ est vide.', 'type' => 'error'];
    } elseif(strlen($sectionname) > 50){
        $_SESSION['toast'] = ['message' => 'Nom de catégorie trop long.', 'type' => 'error'];
    } else {
        $query = "INSERT INTO Section (nom_section) VALUES ('$sectionname')";
        mysqli_query($conn,$query);
        $_SESSION['toast'] = ['message' => 'Catégorie ajoutée avec succès.', 'type' => 'success'];
        header('Location: Adminpanel.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de contrôle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php include('../file/toast.php'); ?>
</head>
<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
*{ margin:0; padding:0; box-sizing:border-box; font-family:'Cairo', sans-serif; }
body{ background: #121416; background-size:cover; background-position:center; min-height:100vh; color:white; }
.dashboard{ display:flex; min-height:100vh; }
.sidebar{ width:280px; background:rgba(255,255,255,0.06); backdrop-filter:blur(12px); border-left:1px solid rgba(255,255,255,0.08); padding:30px 20px; box-shadow:-5px 0 25px rgba(0,0,0,0.3); }
.sidebar h2{ text-align:center; font-size:25px; margin-bottom:40px; color:#f8d27a; letter-spacing:1px; }
.sidebar ul{ list-style:none; }
.sidebar ul li{ margin:22px 0; }
.sidebar ul li a{ text-decoration:none; color:#eee; font-size:19px; padding:12px 15px; display:block; border-radius:12px; transition:0.4s; }
.sidebar ul li a:hover{ background:linear-gradient(45deg,#d4af37,#f5d27a); color:#111; transform:translateX(-5px); }
.logout{ margin-top:40px; display:block; text-align:center; padding:14px; border-radius:12px; text-decoration:none; color:white; background:linear-gradient(45deg,#c0392b,#e74c3c); transition:0.4s; font-size:18px; }
.logout:hover{ transform:scale(1.03); box-shadow:0 0 15px rgba(231,76,60,0.5); }
.content{ flex:1; padding:40px; }
label{ display:block; text-align:center; font-size:42px; margin-bottom:35px; color:#f8d27a; text-shadow:0 0 12px rgba(248,210,122,0.4); }
.add-section{ display:flex; gap:15px; margin-bottom:35px; }
.add-section input{ flex:1; height:55px; border:none; outline:none; padding:15px; border-radius:15px; background:rgba(255,255,255,0.08); color:white; font-size:18px; border:1px solid rgba(255,255,255,0.1); backdrop-filter:blur(5px); }
.add-section input::placeholder{ color:#ccc; }
.add-section button{ width:140px; border:none; border-radius:15px; background:linear-gradient(45deg,#d4af37,#f5d27a); color:#111; font-size:18px; font-weight:bold; cursor:pointer; transition:0.4s; }
.add-section button:hover{ transform:translateY(-3px); box-shadow:0 8px 20px rgba(212,175,55,0.4); }
table{ width:100%; border-collapse:collapse; overflow:hidden; border-radius:20px; background:rgba(255,255,255,0.06); backdrop-filter:blur(10px); box-shadow:0 10px 25px rgba(0,0,0,0.25); }
table th{ background:rgba(212,175,55,0.15); color:#f8d27a; padding:18px; font-size:20px; }
table td{ text-align:center; padding:20px; border-bottom:1px solid rgba(255,255,255,0.06); color:#eee; font-size:17px; }
table tr:hover{ background:rgba(255,255,255,0.04); }
.delete-btn{ border:none; padding:12px 18px; border-radius:12px; background:linear-gradient(45deg,#ff416c,#ff4b2b); color:white; cursor:pointer; transition:0.4s; font-size:15px; }
.delete-btn:hover{ transform:scale(1.05); box-shadow:0 0 15px rgba(255,75,43,0.4); }
@media(max-width:900px){ .dashboard{ flex-direction:column; } .sidebar{ width:100%; border:none; } .content{ padding:20px; } .add-section{ flex-direction:column; } .add-section button{ width:100%; height:55px; } table{ display:block; overflow-x:auto; } }
</style>
<body>
    <?php
    if(isset($_SESSION['toast'])){
        $t = $_SESSION['toast'];
        echo "<script>window.addEventListener('load', () => showToast('{$t['message']}', '{$t['type']}'));</script>";
        unset($_SESSION['toast']);
    }
    ?>
  <div class="dashboard">
    <div class="sidebar">
      <h2>PAGE DE CONTROLE</h2>
      <ul>
        <li><a href="../index.php"><i class="fa-solid fa-house"></i> Page principal</a></li>
        <li><a href="product.php"><i class="fa-solid fa-spray-can-sparkles"></i> Page Produits</a></li>
        <li><a href="./addproduct.php"><i class="fa-solid fa-folder-open"></i> Ajouter un produit</a></li>
        <li><a href="../commande.php"><i class="fa-solid fa-users"></i> Demandes des clients</a></li>
        <li><a href="moderate_comments.php"><i class="fa-solid fa-comments"></i> Modérer les commentaires</a></li>
      </ul>
      <a href="logout.php" class="logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> Déconnexion</a>
    </div>
    <div class="content">
        <form action="Adminpanel.php" method="post">
               <label for="section">Ajouter une nouvelle section</label>
            <div class="add-section">
               <input type="text" name="sectionname" id="section" placeholder="Saisissez le nom du département">
               <button class="add" type="submit" name="secadd">Ajouter</button>
            </div>
        </form>
      <table>
    <tr>
        <th>ID</th>
        <th>Nom de section</th>
        <th>Supprimer la catégorie</th>
    </tr>
    <?php
    $query = "SELECT * FROM Section";
    $result = mysqli_query($conn,$query);
    while($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?php echo $row['id_section']; ?></td>
        <td><?php echo $row['nom_section']; ?></td>
        <td>
<form action="delete_section.php" method="POST">
    <input type="hidden" name="Id" value="<?php echo $row['id_section']; ?>">
    <button class="delete-btn" type="submit" onclick="return confirm('Voulez-vous supprimer cette section ?')">Supprimer</button>
</form>
</td>
    </tr>
    <?php
    }
    ?>
</table>
</body>
</html>
