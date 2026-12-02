const body = document.querySelector("body"),
      sidebar = body.querySelector(".sidebar"),
      toggle = body.querySelector(".toggle"),
      searchBtn = body.querySelector(".search-box"),
      modeSwitch = body.querySelector(".toggle-switch"),
      modeText = body.querySelector(".mode-text");


// ===== SIDEBAR =====

if (sidebar) {

    const estadoSidebar = localStorage.getItem("sidebar");

    if (estadoSidebar === "close") {
        sidebar.classList.add("close");
    } else if (estadoSidebar === "open") {
        sidebar.classList.remove("close");
    }

    if (toggle) {
        toggle.addEventListener("click", () => {

            sidebar.classList.toggle("close");

            localStorage.setItem(
                "sidebar",
                sidebar.classList.contains("close")
                    ? "close"
                    : "open"
            );

        });
    }
}


// ===== DARK MODE =====

function aplicarTema() {

    const modoOscuro = localStorage.getItem("mode") === "dark";

    body.classList.toggle("dark", modoOscuro);

    if (modeText) {
        modeText.innerText = modoOscuro
            ? "Light Mode"
            : "Dark Mode";
    }
}


// Aplicar tema al cargar cualquier página

aplicarTema();


// Cambiar tema si existe el interruptor

if (modeSwitch) {

    modeSwitch.addEventListener("click", () => {

        const nuevoModo = body.classList.contains("dark")
            ? "light"
            : "dark";

        localStorage.setItem("mode", nuevoModo);

        aplicarTema();

    });

}


// Sincronizar el tema entre pestañas

window.addEventListener("storage", (event) => {

    if (event.key === "mode") {
        aplicarTema();
    }

});