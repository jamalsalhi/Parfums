<?php
session_start();
include('../include/connscted.php');

// Handle update
if(isset($_POST['update_pro']) && isset($_GET['id_new'])){
    $id_new = $_GET['id_new'];
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $old_price = $_POST['old_price'] ?? '';
    $colection = $_POST['colection'] ?? '';
    $prodescrip = $_POST['prodescrip'] ?? '';
    $prosize = $_POST['prosize'] ?? '';
    $IMAGENAME = $_FILES['img']['name'] ?? '';
    $imageTmp = $_FILES['img']['tmp_name'] ?? '';

    if(empty($prodescrip)){
        $_SESSION['toast'] = ['message' => 'Veuillez ajouter les détails du produit', 'type' => 'error'];
    } else {
        if(!empty($IMAGENAME)){
            $img = rand(0,5000) . "_" . $IMAGENAME;
            move_uploaded_file($imageTmp,"../uploads/img/" . $img);
            $query = "UPDATE Produit SET nom_prd='$name', prix_actuel='$price', ancien_prix='$old_price', img_prd='$img', section_prd='$colection', Dscription_prd='$prodescrip', taille_prd='$prosize' WHERE id_produit='$id_new'";
        } else {
            $query = "UPDATE Produit SET nom_prd='$name', prix_actuel='$price', ancien_prix='$old_price', section_prd='$colection', Dscription_prd='$prodescrip', taille_prd='$prosize' WHERE id_produit='$id_new'";
        }
        $result = mysqli_query($conn,$query);
        if($result){
            $_SESSION['toast'] = ['message' => 'Le produit a été mis à jour avec succès', 'type' => 'success', 'redirect' => '../index.php'];
        } else {
            $_SESSION['toast'] = ['message' => 'La mise à jour a échoué', 'type' => 'error'];
        }
    }
}

// Fetch data for form
$id_to_fetch = $_GET['id'] ?? ($_GET['id_new'] ?? null);
$row = ['id_produit' => '', 'nom_prd' => '', 'img_prd' => '', 'prix_actuel' => '', 'ancien_prix' => '', 'Dscription_prd' => '', 'taille_prd' => '', 'section_prd' => ''];
if($id_to_fetch){
    $query = "SELECT * FROM Produit WHERE id_produit='$id_to_fetch'";
    $result = mysqli_query($conn,$query);
    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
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
      /* page d'ajoute de product*/
   @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

body{
    background: #121416;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    padding: 40px 15px;
    overflow-x: hidden;
}

/* MAIN */

main{
    width: 100%;
    max-width: 850px;
}

/* FORM CARD */

.form_product{
    width: 100%;
    background: linear-gradient(
        145deg,
        #1b1f22,
        #16191c
    );
    border: 2px solid rgb(172, 229, 172);
    border-radius: 25px;
    padding: 45px;
    box-shadow:
    0 10px 40px rgba(0,0,0,0.45),
    0 0 20px rgba(172,229,172,0.12);
    position: relative;
    overflow: hidden;
}

/* LIGHT EFFECT */

.form_product::before{
    content: "";
    position: absolute;
    width: 250px;
    height: 250px;
    background: rgba(172,229,172,0.08);
    border-radius: 50%;
    top: -100px;
    right: -80px;
}

/* TITLE */

.form_product h1{
    color: rgb(172, 229, 172);
    text-align: center;
    margin-bottom: 35px;
    font-size: 38px;
    font-weight: 700;
    letter-spacing: 1px;
    position: relative;
}

.form_product h1::after{
    content: "";
    width: 90px;
    height: 4px;
    background: rgb(172, 229, 172);
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 20px;
}

/* FORM */

.form_product form{
    display: flex;
    flex-direction: column;
    gap: 20px;
    position: relative;
}

/* LABEL */

.form_product label{
    color: #fff;
    font-size: 15px;
    font-weight: 500;
    margin-bottom: -10px;
}

/* INPUTS */

.form_product input,
.form_product select,
.form_product textarea{
    width: 100%;
    padding: 16px 18px;
    border-radius: 14px;
    border: 2px solid transparent;
    background: #121416;
    color: #fff;
    font-size: 15px;
    outline: none;
    transition: 0.3s ease;
}

/* PLACEHOLDER */

.form_product input::placeholder,
.form_product textarea::placeholder{
    color: #999;
}

/* FOCUS */

.form_product input:focus,
.form_product select:focus,
.form_product textarea:focus{
    border-color: rgb(172, 229, 172);
    box-shadow: 0 0 12px rgba(172,229,172,0.35);
    transform: translateY(-2px);
}

/* FILE INPUT */

input[type="file"]{
    cursor: pointer;
    padding: 14px;
}

/* TEXTAREA */

textarea{
    resize: none;
    min-height: 120px;
}

/* SELECT */

select{
    cursor: pointer;
}

/* BUTTON */

.button{
    width: 100%;
    margin-top: 10px;
    padding: 17px;
    border: none;
    border-radius: 14px;
    background: rgb(172, 229, 172);
    color: #121416;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.35s ease;
    box-shadow: 0 5px 20px rgba(172,229,172,0.25);
}

/* BUTTON HOVER */

.button:hover{
    background: #fff;
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(255,255,255,0.18);
}

/* BUTTON ACTIVE */

.button:active{
    transform: scale(0.98);
}

/* RESPONSIVE */

@media(max-width:900px){

    .form_product{
        padding: 35px;
    }

    .form_product h1{
        font-size: 32px;
    }

}

@media(max-width:600px){

    body{
        padding: 20px 12px;
    }

    .form_product{
        padding: 25px 20px;
        border-radius: 18px;
    }

    .form_product h1{
        font-size: 26px;
    }

    .form_product input,
    .form_product select,
    .form_product textarea{
        padding: 14px;
        font-size: 14px;
    }

    .button{
        padding: 15px;
        font-size: 16px;
    }

}

@media(max-width:400px){

    .form_product h1{
        font-size: 22px;
    }

    .form_product{
        padding: 20px 15px;
    }

}
</style>
<body>
    <?php
    if(isset($_SESSION['toast'])){
        $t = $_SESSION['toast'];
        echo "<script>
            window.addEventListener('load', function() {
                showToast('{$t['message']}', '{$t['type']}');
            });";
        if(isset($t['redirect'])) {
            echo "setTimeout(() => window.location.href='{$t['redirect']}', 1500);";
        }
        echo "</script>";
        unset($_SESSION['toast']);
    }
    ?>
    <center>

          <main>
               <div class="form_product">
                  <h1>Modification du produit</h1>
                  <form action="update.php?id_new=<?php echo $row['id_produit'];?>" method="post" enctype="multipart/form-data">
                   <label for="name">Titre du produit</label>
                   <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($row['nom_prd']);?>">

                   <label for="file">Image du produit</label>
                   <input type="file" name="img" id="file">

                   <label for="price">Prix de produit</label>
                   <input type="text" name="price" id="price" value="<?php echo htmlspecialchars($row['prix_actuel']);?>">

                   <label for="old_price">Ancien prix du produit</label>
                   <input type="text" name="old_price" id="old_price" value="<?php echo htmlspecialchars($row['ancien_prix']);?>">

                   <label for="description">Détails du produit</label>
                   <input type="text" name="prodescrip" id="description" value="<?php echo htmlspecialchars($row['Dscription_prd']);?>">

                   <label for="size">Tailles disponibles</label>
                   <input type="text" name="prosize" id="size" value="<?php echo htmlspecialchars($row['taille_prd']);?>">

                    <label for="marque">Marque</label>
        <select name="marque" id="marque">
            <option value="">Choisir une marque</option>
            <?php
            $marques = ['Chanel', 'Dior', 'Armani', 'Guerlain', 'Yves Saint Laurent', 'Hermes'];
            foreach($marques as $m) {
                $selected = ($row['Marque_prd'] == $m) ? 'selected' : '';
                echo '<option value="'.$m.'" '.$selected.'>'.$m.'</option>';
            }
            ?>
        </select>

                     <div>
                          <label for="form_control">Colection</label>
                    <select name="colection" id="form_control">
                         <?php
                         $cquery="SELECT * FROM Section";
                         $cresult=mysqli_query($conn,$cquery);
                         while($srow=mysqli_fetch_assoc($cresult)){
                              $selected = ($row['section_prd'] == $srow['nom_section']) ? 'selected' : '';
                              echo '<option value="'.$srow['nom_section'].'" '.$selected.'>'.$srow['nom_section'].'</option>';
                         }
                         ?>
                         
                    </select>
                    <br>
                    <button class="button" type="submit" name="update_pro" value="UPDATE">Modifier</button>

                    </div>
                  </form>

               </div>
          </main>
     </center>
</body>
</html>