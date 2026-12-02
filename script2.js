const container = document.getElementById("container");

const registerBtn = document.getElementById("register");
const loginBtn = document.getElementById("login");

const mobileRegister = document.getElementById("mobile-register");
const mobileLogin = document.getElementById("mobile-login");


// ===== FORMULARIOS =====

function mostrarRegistro() {
    container.classList.add("active");
}

function mostrarLogin() {
    container.classList.remove("active");
}

registerBtn?.addEventListener("click", mostrarRegistro);
loginBtn?.addEventListener("click", mostrarLogin);

mobileRegister?.addEventListener("click", mostrarRegistro);
mobileLogin?.addEventListener("click", mostrarLogin);


// ===== SIDEBAR =====

const body = document.body;
const sidebar = document.querySelector(".sidebar");
const toggle = document.querySelector(".sidebar .toggle");
const modeSwitch = document.querySelector(".toggle-switch");
const modeText = document.querySelector(".mode-text");

if (sidebar) {

    const estadoSidebar = localStorage.getItem("sidebar");

    if (estadoSidebar === "close") {
        sidebar.classList.add("close");
    } else if (estadoSidebar === "open") {
        sidebar.classList.remove("close");
    }

    toggle?.addEventListener("click", () => {

        sidebar.classList.toggle("close");

        localStorage.setItem(
            "sidebar",
            sidebar.classList.contains("close")
                ? "close"
                : "open"
        );

    });
}


// ===== MODO OSCURO =====

function aplicarTema() {

    const oscuro = localStorage.getItem("mode") === "dark";

    body.classList.toggle("dark", oscuro);

    if (modeText) {
        modeText.innerText = oscuro
            ? "Light Mode"
            : "Dark Mode";
    }

}

aplicarTema();

modeSwitch?.addEventListener("click", () => {

    localStorage.setItem(
        "mode",
        body.classList.contains("dark")
            ? "light"
            : "dark"
    );

    aplicarTema();

});

window.addEventListener("storage", (event) => {

    if (event.key === "mode") {
        aplicarTema();
    }

});