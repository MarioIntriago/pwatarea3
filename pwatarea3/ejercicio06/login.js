const formLogin = document.getElementById("formLogin");
const errorJS = document.getElementById("errorJS");

formLogin.addEventListener("submit", function (evento) {
    const correo = document.getElementById("correo").value.trim();
    const password = document.getElementById("password").value.trim();

    if (correo === "" || password === "") {
        evento.preventDefault();
        errorJS.textContent = "Debe completar todos los campos.";
        return;
    }

    const expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!expresionCorreo.test(correo)) {
        evento.preventDefault();
        errorJS.textContent = "Ingrese un correo electrónico válido.";
        return;
    }

    errorJS.textContent = "";
});
