let category_nav_list = document.querySelector(".category_nav_list");
function Open_Categ_list(){
    category_nav_list.classList.toggle("active")
}

let nav_links = document.querySelector(".nav_links")
function open_menu(){
   nav_links.classList.toggle("active")
}

var cart = document.querySelector(".cart");

function open_close_cart() {
    cart.classList.toggle("active");
}

document.addEventListener("click", function(e){

    const button = e.target.closest(".btn_add_cart");

    if(!button) return;

    if(typeof userLoggedIn !== 'undefined' && !userLoggedIn){
        sessionStorage.setItem("pending_product", JSON.stringify({
            id: button.dataset.id,
            name: button.dataset.name,
            price: button.dataset.price,
            img: button.dataset.img,
            quantity: 1
        }));
        sessionStorage.setItem("pending_redirect", window.location.href);
        window.location.href = "user/login.php";
        return;
    }

    const quantityInput = document.getElementById("quantity");

    const product = {
        id: button.dataset.id,
        name: button.dataset.name,
        price: button.dataset.price,
        img: button.dataset.img,
        quantity: quantityInput ? parseInt(quantityInput.value) : 1
    };

    addToCart(product);

   
    button.disabled = true;

    button.classList.add("active");

    button.innerHTML = `
        <i class="fa-solid fa-check"></i>
        Commander
    `;
});

function addToCart(product) {

    fetch("add_to_cart.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },

       body: `id=${product.id}&name=${product.name}&price=${product.price}&img=${product.img}&quantity=${product.quantity}`
    })

    .then(response => response.text())

    .then(data => {

        console.log(data);

        if(data.trim() === "not_logged_in"){
            window.location.href = "user/login.php";
            return;
        }

        updateCart();
    });
}
function updateCart() {

    fetch("load_cart.php")

    .then(response => response.json())

    .then(cart => {

        const cartItemsContainer =
        document.getElementById("cart_items");

        const checkout_items =
        document.getElementById("checkout_items");

        if(cartItemsContainer){
            cartItemsContainer.innerHTML = "";
        }

        if(checkout_items){
            checkout_items.innerHTML = "";
        }

        let total_price = 0;
        let total_count = 0;

        cart.forEach((item,index)=>{

            let total_price_item =
            item.price * item.quantity;

            total_price += total_price_item;

            total_count += parseInt(item.quantity);

            // CART HOME

            if(cartItemsContainer){

                cartItemsContainer.innerHTML += `

                <div class="item_cart">

                    <img src="${item.img}" alt="">

                    <div class="content">

                        <h4>${item.name}</h4>

                        <p class="price_cart">
                        Dh${total_price_item}
                        </p>

                        <div class="quantity_controle">

                            <button class="decresse_quentity"
                            data-index="${item.id}">
                            -
                            </button>

                            <span class="Quantity">
                            ${item.quantity}
                            </span>

                            <button class="incresse_quentity"
                            data-index="${item.id}">
                            +
                            </button>

                        </div>

                    </div>

                    <button class="delete_item"
                    data-index="${item.id}">

                    <i class="fa-solid fa-trash-can"></i>

                    </button>

                </div>
                `;
            }

            // CHECKOUT PAGE

            if(checkout_items){

                checkout_items.innerHTML += `

                <div class="item_cart">

                    <div class="image_name">

                        <img src="${item.img}" alt="">

                        <div class="content">

                            <h4>${item.name}</h4>

                            <p class="price_cart">
                            Dh${total_price_item}
                            </p>

                            <div class="quantity_controle">

                                <button class="decresse_quentity"
                               data-index="${item.id}">
                                -
                                </button>

                                <span class="Quantity">
                                ${item.quantity}
                                </span>

                                <button class="incresse_quentity"
                                data-index="${item.id}">
                                +
                                </button>

                            </div>

                        </div>

                    </div>

                    <button class="delete_item"
                    data-index="${item.id}">

                    <i class="fa-solid fa-trash-can"></i>

                    </button>

                </div>
                `;
            }

        });

        // TOTAL

        const price_cart_total =
        document.querySelector(".price_cart_total");

        const count_item_cart =
        document.querySelector(".count_item_cart");

        const count_item_header =
        document.querySelector(".count_item_header");

        if(price_cart_total){
            price_cart_total.innerHTML =
            `Dh ${total_price}`;
        }

        if(count_item_cart){
            count_item_cart.innerHTML =
            total_count;
        }

        if(count_item_header){
            count_item_header.innerHTML =
            total_count;
        }

        // CHECKOUT TOTAL

        const subtotal_checkout =
        document.querySelector(".subtotal_checkout");

        const total_checkout =
        document.querySelector(".total_checkout");

        if(subtotal_checkout){
            subtotal_checkout.innerHTML =
            `Dh ${total_price}`;
        }

        if(total_checkout){
            total_checkout.innerHTML =
            `Dh ${total_price + 20}`;
        }

           // EVENTS BUTTONS

        const incresseButtons =
        document.querySelectorAll(".incresse_quentity");

        const decresseButtons =
        document.querySelectorAll(".decresse_quentity");

        incresseButtons.forEach(button => {

            button.addEventListener("click", (event) => {

                const itemIndex =
                event.target.getAttribute("data-index");

                incresseQuantity(itemIndex);

            });

        });

        decresseButtons.forEach(button => {

            button.addEventListener("click", (event) => {

                const itemIndex =
                event.target.getAttribute("data-index");

                decresseQuantity(itemIndex);

            });

        });

        const deleteButtons =
        document.querySelectorAll(".delete_item");

        deleteButtons.forEach(button => {

            button.addEventListener("click", (event) => {

                const itemIndex = event.target
                .closest("button")
                .getAttribute("data-index");

                removeFromCart(itemIndex);

            });

        });

    });
}
                                     /*les buttons de "-" et "+"*/
function incresseQuantity(index){

    fetch("inc_quantity.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },

        body: `index=${index}`

    })

    .then(response => response.text())

    .then(data => {

        console.log(data);

        updateCart();

    });

}



function decresseQuantity(index){

    fetch("dec_quantity.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },

        body: `index=${index}`

    })

    .then(response => response.text())

    .then(data => {

        console.log(data);

        updateCart();

    });

}



function removeFromCart(index) {

    fetch("remove_item.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },

        body: `index=${index}`

    })

    .then(response => response.text())

    .then(data => {

        console.log(data);

        // رجوع button commander
        const buttons = document.querySelectorAll(".btn_add_cart");

        buttons.forEach(button => {

            if(button.dataset.id == index){

                button.disabled = false;

                button.classList.remove("active");

                button.innerHTML = `
                    <i class="fa-solid fa-cart-shopping"></i>
                    Commander
                `;
            }

        });

        updateCart();

    });

}

function updateButtonsState(productId) {

    const allMatchingButtons =
    document.querySelectorAll(`.btn_add_cart[data-id="${productId}"]`);

    allMatchingButtons.forEach(button => {

        button.classList.remove("active");

        button.disabled = false;

        button.innerHTML = `
            <i class="fa-solid fa-cart-shopping"></i>
            Commander
        `;
    });
}

document.addEventListener("DOMContentLoaded", () => {
    updateCart();

    const pending = sessionStorage.getItem("pending_product");
    if(pending){
        sessionStorage.removeItem("pending_product");
        const product = JSON.parse(pending);
        if(product.id && userLoggedIn){
            addToCart(product);
            const redirect = sessionStorage.getItem("pending_redirect");
            sessionStorage.removeItem("pending_redirect");
            if(redirect && !redirect.includes("index.php")){
                window.location.href = redirect;
            }
        }
    }
});
