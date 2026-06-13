var swiper = new Swiper(".slide_swp", {
    pagination: {
        el: ".swiper-pagination",
        dynamicBullests: true,
        clickable: true,
    },
    autoplay: {
        delay: 3000,
    },
    loop: true,
});