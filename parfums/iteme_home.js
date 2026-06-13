fetch('get_products.php')

.then(response => response.json())

.then(data => {

    const swiper_items_sale =
    document.getElementById("swiper_items_sale");

    const swiper_Armani =
    document.getElementById("swiper_Armani");

    const swiper_Dior =
    document.getElementById("swiper_Dior");

    const swiper_Chanel =
    document.getElementById("swiper_Chanel");

    data.forEach(product => {

        const percent_disc =
        product.ancien_prix
        ? Math.floor(
            (product.ancien_prix - product.prix_actuel)
            / product.ancien_prix * 100
          )
        : 0;

        const percent_disc_div =
        product.ancien_prix
        ? `<span class="sale_present">
             %${percent_disc}
           </span>`
        : "";

        const productHTML = `

        <div class="swiper-slide product">

            ${percent_disc_div}

            <div class="img_product">

                <a href="details.php?id=${product.id_produit}">
                    <img src="uploads/img/${product.img_prd}" alt="">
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

                <a href="details.php?id=${product.id_produit}">
                    ${product.nom_prd}
                </a>

            </p>

            <div class="price">

                <p>
                    <span>Dh${product.prix_actuel}</span>
                </p>

                <p class="old_price">
                    ${product.ancien_prix ? "Dh" + product.ancien_prix : ""}
                </p>

            </div>

            <div class="icons">

                <span 
                class="btn_add_cart"

                data-id="${product.id_produit}"
                data-name="${product.nom_prd}"
                data-price="${product.prix_actuel}"
                data-img="uploads/img/${product.img_prd}"
                >

                    <i class="fa-solid fa-cart-shopping"></i>

                    Commander

                </span>

            </div>

        </div>
        `;

        // SALE

        if(product.ancien_prix && swiper_items_sale){

            swiper_items_sale.innerHTML += productHTML;
        }

        // ARMANI

        if(product.section_prd == "Les meilleurs parfums"
        && swiper_Armani){

            swiper_Armani.innerHTML += productHTML;
        }

        // DIOR

        if(product.section_prd == "Evenement Show"
        && swiper_Dior){

            swiper_Dior.innerHTML += productHTML;
        }

        // CHANEL

        if(product.section_prd == "Les pack"
        && swiper_Chanel){

            swiper_Chanel.innerHTML += productHTML;
        }

    });

})

.catch(error => {

    console.log(error);

})

.finally(() => {

    new Swiper(".slide_product", {
        slidesPerView: 5,
        spaceBetween: 20,
        pagination: {
            el: ".swiper-pagination",
            dynamicBullests: true,
            clickable: true,
        },
        autoplay: {
            delay: 3000,
        },
        loop: false,
        breakpoints: {
            1200: { slidesPerView: 5, spaceBetween: 20 },
            1004: { slidesPerView: 4, spaceBetween: 20 },
            700: { slidesPerView: 3, spaceBetween: 15 },
            0: { slidesPerView: 2, spaceBetween: 10 }
        }
    });

});

