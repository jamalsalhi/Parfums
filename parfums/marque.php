<?php
include('file/header.php');
?>
<style>

main{
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    padding: 30px;
}

.product{
    width: 260px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: 0.3s ease;
    position: relative;
}

.product:hover{
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.img_product{
    width: 100%;
    height: 280px;
    overflow: hidden;
}

.img_product img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s;
}

.product:hover .img_product img{
    transform: scale(1.08);
}

.stars{
    text-align: center;
    color: #f7b500;
    margin-top: 12px;
    font-size: 14px;
}

.name_product{
    text-align: center;
    padding: 10px;
    min-height: 55px;
}

.name_product a{
    text-decoration: none;
    color: #222;
    font-size: 17px;
    font-weight: bold;
    transition: 0.3s;
}

.name_product a:hover{
    color: #07ac61;
}

.price{
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.price span{
    color: #07ac61;
    font-size: 20px;
    font-weight: bold;
}

.old_price{
    color: #999;
    text-decoration: line-through;
    font-size: 14px;
}

.icons{
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    border-top: 1px solid #eee;
}

.btn_add_cart{
    background: #07ac61;
    color: white;
    padding: 10px 15px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
    user-select: none;
}

.btn_add_cart:hover{
    background: #05894d;
}

.notification{
    width: 100%;
    text-align: center;
    padding: 30px;
    font-size: 22px;
    color: #555;
}
</style>

<main>

<?php

$marque = $_GET['marque'] ?? '';

$query = "SELECT * FROM Produit
          WHERE Marque_prd='$marque'
          ORDER BY id_produit DESC";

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
        data-img="uploads/img/<?php echo $row['img_prd']; ?>">

            <i class="fa-solid fa-cart-shopping"></i>
            commander

        </span>

    </div>

</div>

<?php

    }

}else{

    echo '<div class="notification">
            Aucun parfum disponible pour cette marque.
          </div>';

}

?>

</main>
<?php
include('file/footer.php');
?>