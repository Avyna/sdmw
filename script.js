document.getElementById('hamburger').addEventListener('click', function() {
    const menu = document.getElementById('menu');
    menu.classList.toggle('active');  // Toggle the "active" class to show/hide the menu
});
const form = document.querySelector("form"),
        nextBtn = form.querySelector(".nextBtn"),
        backBtn = form.querySelector(".backBtn"),
        allInput = form.querySelectorAll(".first input");
nextBtn.addEventListener("click", ()=> {
    allInput.forEach(input => {
        if(input.value != ""){
            form.classList.add('secActive');
        }else{
            form.classList.remove('secActive');
        }
    })
});
backBtn.addEventListener("click", () => form.classList.remove('secActive'));

// Atur margin atas container berdasarkan tinggi navbar
window.addEventListener("DOMContentLoaded", () => {
    const navbar = document.getElementById("navbar");
    const container = document.querySelector(".container");
    
    if (navbar && container) {
        const navbarHeight = navbar.offsetHeight;
        container.style.marginTop = `${navbarHeight + 20}px`; // kasih sedikit spasi (20px)
    }
});
container.style.marginTop = `${navbarHeight + 5}px`;