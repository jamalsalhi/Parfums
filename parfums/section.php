<?php
include('file/header.php');
?>
<style>

main{
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    padding: 20px;
}

.product{
    width: 250px;
    background: #fff;
    overflow: hidden;
    box-shadow: 5px 5px 10px var(--border_color);
    border-color: 1px solid var(--color_heading);
    border-radius: 5px;
    position: relative;
}

</style>

<main>

<?php

$section = $_GET['section'] ?? '';

$query = "SELECT * FROM Produit WHERE section_prd='$section' ORDER BY id_produit DESC";
$result = mysqli_query($conn , $query);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

?>

        <div class="product">

            <div class="img_product">
                   <a href="details.php?id=<?php echo $row['id_produit']; ?>">
                   <img src="uploads/img/<?php echo $row['img_prd']; ?>" alt="">
                    </a>
            </div>
            <div class="stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
            </div>

            <p class="name_product">
                <a href="details.php?id=<?php echo $row['id_produit']; ?>">
                <?php echo $row['nom_prd']; ?>
                </a>
            </p>

            <div class="price">
                <p>
                    <span>Dh <?php echo $row['prix_actuel']; ?></span>
                </p>

                <p class="old_price">
                    Dh <?php echo $row['ancien_prix']; ?>
                </p>
            </div>

            <div class="icons">

                <span
class="btn_add_cart"

data-id="<?php echo $row['id_produit']; ?>"

data-name="<?php echo $row['nom_prd']; ?>"

data-price="<?php echo $row['prix_actuel']; ?>"

data-img="uploads/img/<?php echo $row['img_prd']; ?>"

>

    <i class="fa-solid fa-cart-shopping"></i>
    commander

</span>

            </div>

        </div>

<?php

    }

}else{

    echo '<div class="notification">
            les parfums que vous recherchez ne sont pas disponibles dans cette section.
          </div>';

}

?>

</main>
<?php
include('file/footer.php');
?>
