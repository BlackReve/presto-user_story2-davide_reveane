// navbar: quando scorro la pagina diventa leggermente più compatta
const navbar = document.querySelector('#navbar');

if (navbar) {
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('navbar-scrolled', window.scrollY > 50);
    });
}
