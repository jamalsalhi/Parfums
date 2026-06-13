<?php
 include('file/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details de produit</title>
</head>
<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    background: rgb(172, 229, 172);
    color:#07ac61;
}

/* MAIN PRODUCT SECTION */
.container_det{
    max-width:1100px;
    margin:60px auto;
    display:flex;
    gap:40px;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(7,172,97,0.2);
    transition:0.4s;
}

.container_det:hover{
    transform: translateY(-6px);
}

/* IMAGE */
.product_img{
    flex:1;
    perspective:1000px;
}

.product_img img{
    width:100%;
    border-radius:15px;
    transition:0.5s;
}

.product_img img:hover{
    transform: rotateY(12deg) scale(1.05);
    box-shadow:0 15px 30px rgba(7,172,97,0.3);
}

/* INFO */
.product_info{
    flex:1;
    display:flex;
    flex-direction:column;
    gap:12px;
}

.product_title{
    font-size:38px;
    color:#07ac61;
    text-transform:uppercase;
    letter-spacing:2px;
}

.product_price{
    font-size:22px;
    color:#07ac61;
}

/* DESCRIPTION */
.product_description{
    font-weight:bold;
    color:#07ac61;
}

.product_info p{
    color:#333;
}

/* QUANTITY */
.qty_input{
    display:flex;
    align-items:center;
    gap:10px;
    margin-top:10px;
}

.qty_input button{
    width:40px;
    height:40px;
    border:none;
    background:#07ac61;
    color:white;
    font-size:18px;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}

.qty_input button:hover{
    background:rgb(172,229,172);
    color:#07ac61;
    transform: scale(1.1) rotate(5deg);
}

.qty_input input{
    width:60px;
    height:40px;
    text-align:center;
    border:2px solid #07ac61;
    border-radius:10px;
    outline:none;
}

/* ADD TO CART BUTTON */
.add_cart{
    margin-top:20px;
    width:100%;
    padding:14px;
    border:none;
    background:#07ac61;
    color:white;
    font-size:18px;
    border-radius:12px;
    cursor:pointer;
    transition:0.4s;
    box-shadow:0 10px 20px rgba(7,172,97,0.3);
}

.add_cart:hover{
    background:rgb(172,229,172);
    color:#07ac61;
    transform: translateY(-5px) scale(1.05);
}

/* RECENT PRODUCTS */
.Container_prod{
    max-width:1100px;
    margin:auto;
}

.recently_add{
    margin-top:30px;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(7,172,97,0.15);
    transition:0.4s;
}

.recently_add:hover{
    transform: rotateX(5deg);
}

.recently_add h4{
    color:#07ac61;
    margin-bottom:10px;
}

/* IMAGES & CARDS */
.added_img{
    display:flex;
    gap:15px;
    flex-wrap: wrap;
}

.product-card {
    flex: 1 1 calc(33.33% - 15px);
    background: #f9f9f9;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd;
    transition: 0.4s;
}

.product-card:hover {
    box-shadow: 0 5px 15px rgba(7,172,97,0.2);
    transform: translateY(-5px);
}

.product-card a {
    text-decoration: none;
    color: #07ac61;
}

.product-card img {
    width: 100%;
    max-height: 150px;
    object-fit: contain;
    border-radius: 5px;
    transition: 0.4s;
}

.product-card p {
    margin-top: 10px;
    font-weight: bold;
}

/* COMMENTS */
.comment_info{
    max-width:1100px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(7,172,97,0.15);
}

.comment_info h5{
    color:#07ac61;
    margin-bottom:10px;
}

/* TEXTAREA */
textarea{
    width:100%;
    height:110px;
    border:2px solid #07ac61;
    border-radius:10px;
    padding:10px;
    outline:none;
    transition:0.3s;
}

textarea:focus{
    transform: scale(1.02);
    box-shadow:0 0 12px rgba(7,172,97,0.3);
}

/* COMMENT BUTTON */
.add_comment{
    margin-top:10px;
    padding:10px 18px;
    border:none;
    background:#07ac61;
    color:white;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}

.add_comment:hover{
    background:rgb(172,229,172);
    color:#07ac61;
    transform: translateY(-3px);
}

/* RESPONSIVE */
@media(max-width:768px){
    .container_det{
        flex-direction:column;
    }

    .added_img{
        flex-wrap:wrap;
    }
}
.comments{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

/* EACH COMMENT CARD */
.comment{
    background: linear-gradient(135deg, white, rgb(172,229,172));
    border-left: 5px solid #07ac61;
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 10px 20px rgba(7,172,97,0.15);
    transition: 0.4s;
    position: relative;
    overflow: hidden;
}

/* 3D hover effect */
.comment:hover{
    transform: translateY(-8px) rotateX(5deg);
    box-shadow: 0 15px 30px rgba(7,172,97,0.25);
}

/* small decorative glow */
.comment::before{
    content:"";
    position:absolute;
    top:-50%;
    left:-50%;
    width:200%;
    height:200%;
    background: radial-gradient(circle, rgba(7,172,97,0.15), transparent 60%);
    transform: rotate(25deg);
}

/* text inside comment */
.comment{
    color:#07ac61;
    font-size:14px;
    line-height:1.5;
}

/* user name (if you add later) */
.comment strong{
    display:block;
    margin-bottom:5px;
    font-size:15px;
    color:#07ac61;
}
</style>
<body>
    <main>
        <?php

$row = null;

if(isset($_GET['id'])){

    $id = (int) $_GET['id'];

    $query = "SELECT * FROM Produit WHERE id_produit = '$id'";

    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_assoc($result);
}

?>
        <div class="container_det">
           <div class="product_img">
            <img src="uploads/img/<?php echo $row['img_prd'];?>">
           </div>
              <div class="product_info">
                <h1 class="product_title"><?php echo $row['nom_prd'];?></h1>
                <h2 class="product_price">Prix: <?php echo $row['prix_actuel'];?>Dh &nbsp;</h2>
                <h3>Taille: <?php echo $row['taille_prd'];?> &nbsp;</h3>
                <h4 class="product_description">Description</h4>
                <p><?php echo $row['Dscription_prd'];?></p>
                <div class="qty_input">
                    <button class="qty_cont_mins">-</button>
                    <input type="number" id="quantity" value="1" min="1" max="7">
                    <button class="qty_cont_add">+</button>
                </div>
                <div class="submit">
                   <button 
class="add_cart btn_add_cart"

data-id="<?php echo $row['id_produit']; ?>"

data-name="<?php echo $row['nom_prd']; ?>"

data-price="<?php echo $row['prix_actuel']; ?>"

data-img="uploads/img/<?php echo $row['img_prd']; ?>"

type="button"
>

<i class="fa-solid fa-cart-shopping"></i>
Commander

</button>
             

                </div>
              </div>

           
        </div>
    </main>
    <hr>
    <div class="Container_prod">
        <div class="recently_add">
            <h4>Nouveaux parfums</h4>
            <div class="added_img">
            <?php
            $query="SELECT * FROM Produit WHERE id_produit!='$id' ORDER BY rand() LIMIT 3";
            $result=mysqli_query($conn,$query);
            while($row=mysqli_fetch_assoc($result)){ 
            ?>
            <div class="product-card">
                <a href="details.php?id=<?php echo $row['id_produit'];?>">
                    <img src="uploads/img/<?php echo $row['img_prd'];?>" alt="<?php echo $row['nom_prd']; ?>">
                    <p><?php echo $row['nom_prd']; ?></p>
                </a>
            </div>
            <?php
             }
            ?>
            </div>
        </div>
    </div>

    <div class="comment_info">
        <?php
      @$commentaire =$_POST['commentaire'];
      @$add_comment =$_POST['add_comment'];
      @$product_id =$_POST['product_id'];
      if(isset($add_comment)){
        if(empty($commentaire)){
            echo '<script>showToast("N\'hésitez pas à nous faire part de votre avis, il compte pour nous!", "info")</script>';
        
      }else{
        $query="INSERT INTO Commentaire (product_id, contenu_comt, status) VALUES('$product_id', '$commentaire', 'pending')";
        $result=mysqli_query($conn,$query);
      }
      }

       $query="SELECT * FROM Commentaire WHERE product_id = '$id' AND status = 'approved'";
       $result=mysqli_query($conn,$query);
    ?>
         <h5>Vos commentaires sur nos produits sont importants pour nous</h5>
         <form action="" method="post">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
            <textarea name="commentaire" placeholder="Evaluez ce produit"></textarea>
            <button class="add_comment" type="submit" name="add_comment">Envoyer</button>
         </form>
         <h5>Avis clients</h5>
          <div class="comments">
          <?php
          if(mysqli_num_rows($result) > 0){
            while($row=mysqli_fetch_assoc($result)){
                echo "<div class='comment'>".$row ['contenu_comt']."</div>";
            }
            
          }
          ?>
             
         </div>
    </div>
              
         <script>

let plusBtn = document.querySelector(".qty_cont_add");
let minusBtn = document.querySelector(".qty_cont_mins");
let quantityInput = document.querySelector("#quantity");

plusBtn.addEventListener("click", () => {

    let currentValue = parseInt(quantityInput.value);

    let max = parseInt(quantityInput.max);

    if(currentValue < max){
        quantityInput.value = currentValue + 1;
    }

});

minusBtn.addEventListener("click", () => {

    let currentValue = parseInt(quantityInput.value);

    let min = parseInt(quantityInput.min);

    if(currentValue > min){
        quantityInput.value = currentValue - 1;
    }

});

</script> 
<script src="index.js"></script>    
</body>
</html>