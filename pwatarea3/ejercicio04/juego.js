const formJuego = document.getElementById("formJuego");
const error = document.getElementById("error");

formJuego.addEventListener("submit", function (evento) {
    const numero = Number(document.getElementById("numero").value);

    if (!numero) {
        evento.preventDefault();
        error.textContent = "Debe ingresar un número.";
        return;
    }

    if (numero < 1 || numero > 20) {
        evento.preventDefault();
        error.textContent = "El número debe estar entre 1 y 20.";
        return;
    }

    error.textContent = "";
});
