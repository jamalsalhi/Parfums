<?php
include('file/header.php');
?>
<style>

.products_container{
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    padding: 20px;
}

.product{
    width: 250px;
}

.not_found{
    color: black;
    text-align: center;
    width: 500px;
    background-color: #07ac61;
    border: 1px solid #07ac61;
    padding: 40px;
    font-size: 40px;
    margin: auto;
}
</style>

<?php
if(isset($_GET['btn_search'])){

    $search = $_GET['search_input'] ?? '';

    $query = "SELECT * FROM Produit 
              WHERE Dscription_prd LIKE '%$search%'
              OR nom_prd LIKE '%$search%'
              OR id_produit LIKE '%$search%'
              OR prix_actuel LIKE '%$search%'";

    $result = mysqli_query($conn,$query);

    echo "<div class='products_container'>";

    if(mysqli_num_rows($result) > 0){

        while($row = mysqli_fetch_assoc($result)){

            echo "

            <div class='product'>

                <div class='img_product'>
                    <a href='details.php?id=".$row['id_produit']."'>
                        <img src='uploads/img/".$row['img_prd']."' alt=''>
                    </a>
                </div>

                <div class='stars'>
                    <i class='fa-solid fa-star'></i>
                    <i class='fa-solid fa-star'></i>
                    <i class='fa-solid fa-star'></i>
                    <i class='fa-solid fa-star'></i>
                    <i class='fa-solid fa-star'></i>
                </div>

                <p class='name_product'>
                    <a href='details.php?id=".$row['id_produit']."'>".$row['nom_prd']."</a>
                </p>

                <div class='price'>
                    <p><span>Dh ".$row['prix_actuel']."</span></p>
                    <p class='old_price'>Dh ".$row['ancien_prix']."</p>
                </div>

                <div class='icons'>

    <span class='btn_add_cart'
          data-id='".$row['id_produit']."'
          data-name='".$row['nom_prd']."'
          data-price='".$row['prix_actuel']."'
          data-img='uploads/img/".$row['img_prd']."'>

        <i class='fa-solid fa-cart-shopping'></i>
        commander
    </span>

</div>

            </div>

            ";

        }

    } else {

        echo "<p class='not_found'>Aucun produit trouvé</p>";
    }

    echo "</div>";
}

include('file/footer.php');
?>