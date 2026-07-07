const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-menu");
const navLinks = document.querySelectorAll(".nav-link");

hamburger.addEventListener("click", () => {

    hamburger.classList.toggle("active");
    navMenu.classList.toggle("active");

    document.body.classList.toggle("menu-open");

});

// chiusura menu quando clicchi una voce
navLinks.forEach(link => {

    link.addEventListener("click", () => {

        hamburger.classList.remove("active");
        navMenu.classList.remove("active");

        document.body.classList.remove("menu-open");

    });

});


// FORM SIMULATO INVIO
const form = document.getElementById("contactForm");
const successMsg = document.querySelector(".success-msg");

if(form){
form.addEventListener("submit", function(e){
e.preventDefault();

successMsg.style.display = "block";

setTimeout(() => {
successMsg.style.display = "none";
form.reset();
}, 3000);

});
}