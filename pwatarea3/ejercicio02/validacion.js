const formulario = document.getElementById("formularioContacto");
const error = document.getElementById("error");

formulario.addEventListener("submit", function (evento) {
    const nombre = document.getElementById("nombre").value.trim();
    const correo = document.getElementById("correo").value.trim();
    const mensaje = document.getElementById("mensaje").value.trim();

    if (nombre === "" || correo === "" || mensaje === "") {
        evento.preventDefault();
        error.textContent = "Todos los campos son obligatorios.";
        return;
    }

    const expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!expresionCorreo.test(correo)) {
        evento.preventDefault();
        error.textContent = "Ingrese un correo electrónico válido.";
        return;
    }

    error.textContent = "";
});
