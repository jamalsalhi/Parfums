<?php
session_start();
include('../include/connscted.php');

if(isset($_POST['proadd'])){
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $old_price = $_POST['old_price'] ?? '';
    $marque = $_POST['marque'] ?? '';
    $colection = $_POST['colection'] ?? '';
    $prodescrip = $_POST['prodescrip'] ?? '';
    $prosize = $_POST['prosize'] ?? '';
    $IMAGENAME = $_FILES['img']['name'] ?? '';
    $imageTmp = $_FILES['img']['tmp_name'] ?? '';

    if(empty($name) || empty($price) || empty($old_price) || empty($marque) || empty($colection) || empty($prodescrip) || empty($prosize)){
        $_SESSION['toast'] = ['message' => 'Veuillez remplir tous les champs', 'type' => 'error'];
    } else {
        $img = rand(0,5000) . "_" . $IMAGENAME;
        move_uploaded_file($imageTmp,"../uploads/img/" . $img);
        $query = "INSERT INTO Produit (nom_prd,prix_actuel,ancien_prix,img_prd,Marque_prd,section_prd,Dscription_prd,taille_prd) VALUES ('$name','$price','$old_price','$img','$marque','$colection','$prodescrip','$prosize')";
        $result = mysqli_query($conn,$query);
        if($result){
            $_SESSION['toast'] = ['message' => 'Le produit a été ajouté avec succès', 'type' => 'success'];
        } else {
            $_SESSION['toast'] = ['message' => 'Erreur SQL : ' . mysqli_error($conn), 'type' => 'error'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Ajout de produits</title>
     <link rel="stylesheet" href="../scal.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
     <?php include('../file/toast.php'); ?>
</head>
<style>
/* ... (existing styles) ... */
   @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
*{ margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
body{ background: #121416; min-height: 100vh; display: flex; justify-content: center; padding: 40px 15px; overflow-x: hidden; }
main{ width: 100%; max-width: 850px; }
.form_product{ width: 100%; background: linear-gradient(145deg, #1b1f22, #16191c); border: 2px solid rgb(172, 229, 172); border-radius: 25px; padding: 45px; box-shadow: 0 10px 40px rgba(0,0,0,0.45), 0 0 20px rgba(172,229,172,0.12); position: relative; overflow: hidden; }
.form_product::before{ content: ""; position: absolute; width: 250px; height: 250px; background: rgba(172,229,172,0.08); border-radius: 50%; top: -100px; right: -80px; }
.form_product h1{ color: rgb(172, 229, 172); text-align: center; margin-bottom: 35px; font-size: 38px; font-weight: 700; letter-spacing: 1px; position: relative; }
.form_product h1::after{ content: ""; width: 90px; height: 4px; background: rgb(172, 229, 172); position: absolute; bottom: -12px; left: 50%; transform: translateX(-50%); border-radius: 20px; }
.form_product form{ display: flex; flex-direction: column; gap: 20px; position: relative; }
.form_product label{ color: #fff; font-size: 15px; font-weight: 500; margin-bottom: -10px; }
.form_product input, .form_product select, .form_product textarea{ width: 100%; padding: 16px 18px; border-radius: 14px; border: 2px solid transparent; background: #121416; color: #fff; font-size: 15px; outline: none; transition: 0.3s ease; }
.form_product input::placeholder, .form_product textarea::placeholder{ color: #999; }
.form_product input:focus, .form_product select:focus, .form_product textarea:focus{ border-color: rgb(172, 229, 172); box-shadow: 0 0 12px rgba(172,229,172,0.35); transform: translateY(-2px); }
input[type="file"]{ cursor: pointer; padding: 14px; }
textarea{ resize: none; min-height: 120px; }
select{ cursor: pointer; }
.button{ width: 100%; margin-top: 10px; padding: 17px; border: none; border-radius: 14px; background: rgb(172, 229, 172); color: #121416; font-size: 18px; font-weight: 700; cursor: pointer; transition: 0.35s ease; box-shadow: 0 5px 20px rgba(172,229,172,0.25); }
.button:hover{ background: #fff; transform: translateY(-4px); box-shadow: 0 8px 25px rgba(255,255,255,0.18); }
.button:active{ transform: scale(0.98); }
</style>
<body>
    <?php
    if(isset($_SESSION['toast'])){
        $t = $_SESSION['toast'];
        echo "<script>
            window.addEventListener('load', function() {
                showToast('{$t['message']}', '{$t['type']}');
            });
        </script>";
        unset($_SESSION['toast']);
    }
    ?>
    <center>
          <main>
              <div class="form_product">
    <h1>Ajout de produits</h1>
    <form action="addproduct.php" method="post" enctype="multipart/form-data">
        <label for="name">Titre du produit</label>
        <input type="text" name="name" id="name">
        <label for="file">Image du produit</label>
        <input type="file" name="img" id="file">
        <label for="price">Prix de produit</label>
        <input type="text" name="price" id="price">
        <label for="old_price">Ancien prix du produit</label>
        <input type="text" name="old_price" id="old_price">
        <label for="description">Détails du produit</label>
        <input type="text" name="prodescrip" id="description">
        <label for="size">Tailles disponibles</label>
        <input type="text" name="prosize" id="size">
        <label for="marque">Marque</label>
        <select name="marque" id="marque">
            <option value="">Choisir une marque</option>
            <option value="Chanel">Chanel</option>
            <option value="Dior">Dior</option>
            <option value="Armani">Armani</option>
            <option value="Guerlain">Guerlain</option>
            <option value="Yves Saint Laurent">Yves Saint Laurent</option>
            <option value="Hermes">Hermes</option>
        </select>
        <label for="form_control">Colection</label>
        <select name="colection" id="form_control">
            <?php
            $query = "SELECT * FROM Section";
            $result = mysqli_query($conn,$query);
            while($row = mysqli_fetch_assoc($result)){
                echo '<option value="'.$row['nom_section'].'">'.$row['nom_section'].'</option>';
            }
            ?>
        </select>
        <br>
        <button class="button" type="submit" name="proadd">Ajouter</button>
    </form>
</div>
          </main>
     </center>
</body>
</html>
