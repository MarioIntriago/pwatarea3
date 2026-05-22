const botones = document.querySelectorAll(".menu-btn");

botones.forEach((boton) => {
    boton.addEventListener("click", () => {
        const submenu = boton.nextElementSibling;
        submenu.classList.toggle("activo");
    });
});
