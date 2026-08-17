function togglePassword(button) {
    const input = button.previousElementSibling;
    const icon = button.querySelector("img");

    if (input.type === "password") {
        input.type = "text";
        icon.src = "public/img/icon/off-view.png";
        button.setAttribute("data-tooltip", "Ocultar contraseña");
    } else {
        input.type = "password";
        icon.src = "public/img/icon/on-view.png";
        button.setAttribute("data-tooltip", "Ver contraseña");
    }
}
