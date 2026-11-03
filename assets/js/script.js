console.log("PetConnect está funcionando correctamente.");

const telefono = document.getElementById("telefono");

console.log("Campo teléfono:", telefono);

if (telefono) {
    telefono.addEventListener("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 8);
    });
}

const formularioRegistro = document.getElementById("registroForm");

if (formularioRegistro) {

    formularioRegistro.addEventListener("submit", function(event) {

        const password = document.getElementById("password").value;
        const confirmarPassword = document.getElementById("confirmar_password").value;

        const mensaje = document.getElementById("mensajeRegistro");

        mensaje.textContent = "";
        mensaje.className = "mensaje-formulario";

        if (password !== confirmarPassword) {

            event.preventDefault();

            mensaje.textContent = "Las contraseñas no coinciden.";
            mensaje.classList.add("mensaje-error");

            return;
        }

        if (password.length < 8) {

            event.preventDefault();

            mensaje.textContent = "La contraseña debe tener al menos 8 caracteres.";
            mensaje.classList.add("mensaje-error");

            return;
        }

        // Evitar el envío hasta integrar el sistema de registro
        event.preventDefault();

        mensaje.textContent =
            "¡Validación completada! El formulario está listo para integrarse con el sistema de registro.";

        mensaje.classList.add("mensaje-exito");

    });

}