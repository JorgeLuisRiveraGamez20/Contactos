const nombre = document.querySelector('.nombre');
const telefono = document.querySelector('.telefono');
const correo = document.querySelector('.correo');
const guardar = document.querySelector('.btn-guardar');

function limite(e) {
    if (nombre.value === "" || telefono.value === "" || correo.value === "") {
        e.preventDefault();
        alert("Favor de completar todos los campos");
    } else if (telefono.value.length !== 10) {
        e.preventDefault();
        alert("Favor de introducir exactamente 10 caracteres en el teléfono");
    } else if (nombre.value.length >= 31) {
        e.preventDefault();
        alert("Favor de introducir menor de 31 caracteres");
    }
}

guardar.addEventListener('click', limite);