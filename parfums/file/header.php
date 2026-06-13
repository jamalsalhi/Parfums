<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../include/connscted.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page principal</title>
    <link rel="icon" href="parfums.jfif">
    <link rel="stylesheet" href="./scal.css">
    <!-- Link Swiper's CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <?php include('toast.php'); ?>
</head>
<body>

      <div class="cart">
          <div class="top_cart">
               <h3>cart items: <span class="count_item_cart">0</span></h3>
               <span onclick="open_close_cart()" class="close_cart"><i class="fa-regular fa-circle-xmark"></i></span>
          </div>

          <div class="items_in_cart" id="cart_items">
      
          </div>
          

           <div class="bottom_cart">
               <div class="total">
                    <p>Totale:</p>
                    <p class="price_cart_total">0Dh</p>
               </div>
               <div class="button_cart">
                    <a href="paiement.php" class="btn_cart btn">Acheter</a>
                    <span class="btn_cart trans_bg btn">Suivre</span>
               </div>
           </div>

     </div>

     </div>
    
  <header>
    <div class="top_header">
        <div class="container">
            <a href="#" class="logo"><img src="img/logooo.png" alt=""></a>
              <form action="search.php" class="search_box">
                <div class="select_box">

<select id="marque"
onchange="window.location.href='marque.php?marque='+this.value">

    <option value="">Collection</option>

    <?php
    $mq = "SELECT DISTINCT Marque_prd FROM Produit WHERE Marque_prd IS NOT NULL AND Marque_prd != '' ORDER BY Marque_prd";
    $mr = mysqli_query($conn, $mq);
    while($m = mysqli_fetch_assoc($mr)){
        echo '<option value="'.htmlspecialchars($m['Marque_prd']).'">'.htmlspecialchars($m['Marque_prd']).'</option>';
    }
    ?>

</select>

                </div>
                <input type="text" name="search_input" nav="search" id="search" placeholder="Trouvez votre parfum" required>
                <button type="submit" name="btn_search"><i class="fa-brands fa-sistrix"></i></button>
              </form>
               <div class="header_icon">
                   <?php if(isset($_SESSION['client_id'])): ?>
                   <div class="icon">
                    <a href="client_orders.php"><i class="fa-solid fa-list-ul"></i></a>
                   </div>
                   <?php endif; ?>
                   <div onclick=" open_close_cart()" class="icon">
                    <i class="fa-solid fa-cart-shopping"></i>
                     <span class="count count_item_header">0</span>
                   </div>
              </div>

        </div>

    </div>

    <div class="button_header">
       <div class="container">
            <nav class="nav">
               <span onclick="open_menu()" class="open_menu"><i class="fa-solid fa-bars"></i></span>
                <div class="category_nav">
                     <div onclick=" Open_Categ_list()" class="category_btn">
                          <i class="fa-solid fa-bars"></i>
                          <p>Les offres</p>
                          <i class="fa-solid fa-angle-down"></i>
                     </div>

                     <div class="category_nav_list">
                        <a href="#section_meilleurs_parfums">Les meilleurs parfums</a>
                        <a href="#section_evenement">Evenement Show</a>
                        <a href="#section_pack">Les pack</a>
                      </div>

                </div>
              
                
             <ul class="nav_links">
               <span onclick="open_menu()" class="close_menu"><i class="fa-regular fa-circle-xmark"></i></span>
                  <li class="active"><a href="index.php">Home</a></li>
                  
                     <?php
                    $query="SELECT * FROM Section WHERE nom_section NOT IN ('Les meilleurs parfums', 'Evenement Show', 'Les pack')";
                    $result=mysqli_query($conn,$query);
                    while($row=mysqli_fetch_assoc($result)){
                     ?>   
                    

                  <li><a href="section.php?section=<?php echo urlencode($row['nom_section']);?>"><?php echo $row['nom_section'];?></a></li>


                <?php                
                }
                 ?> 
             </ul>
            </nav>
             
           <div class="login_signup btns">
                <?php if(isset($_SESSION['client_id'])): ?>
                    <a href="user/logout.php" class="btn">Déconnexion <i class="fa-solid fa-right-from-bracket"></i></a>
                <?php else: ?>
                    <a href="user/login.php" class="btn">login <i class="fa-solid fa-right-to-bracket"></i></a>
                    <a href="user/signup.php" class="btn">Sign Up <i class="fa-solid fa-user-plus"></i></a>
                <?php endif; ?>
           </div>
      </div> 


    </div>
          

  </header>

<script>
let userLoggedIn = <?php echo isset($_SESSION['client_id']) ? 'true' : 'false'; ?>;
</script>