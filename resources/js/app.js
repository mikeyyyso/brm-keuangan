import "./bootstrap";

function setTheme(theme) {
    document.body.classList.toggle("theme-dark", theme === "dark");
    var toggle = document.getElementById("theme-toggle");
    if (toggle) {
        toggle.textContent = theme === "dark" ? "Light" : "Dark";
    }
}

document.addEventListener("DOMContentLoaded", function () {
    var sidebar = document.getElementById("sidebar");
    var toggle = document.getElementById("menu-toggle");
    if (toggle && sidebar) {
        toggle.addEventListener("click", function (e) {
            e.preventDefault();
            sidebar.classList.toggle("show");
        });
    }

    var laporanToggle = document.getElementById("laporan-toggle");
    var collapseLaporanEl = document.getElementById("collapseLaporan");
    if (laporanToggle && collapseLaporanEl) {
        var initialExpanded =
            collapseLaporanEl.classList.contains("show") ||
            laporanToggle.dataset.expanded === "true" ||
            laporanToggle.getAttribute("aria-expanded") === "true";

        function setLaporanState(expanded) {
            laporanToggle.setAttribute("aria-expanded", String(expanded));
            laporanToggle.dataset.expanded = String(expanded);
            laporanToggle.classList.toggle("expanded", expanded);
            collapseLaporanEl.classList.toggle("show", expanded);
            collapseLaporanEl.style.display = expanded ? "block" : "none";
        }

        setLaporanState(initialExpanded);

        laporanToggle.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            setLaporanState(
                laporanToggle.getAttribute("aria-expanded") !== "true",
            );
        });
    }

    var themeToggle = document.getElementById("theme-toggle");
    var savedTheme = localStorage.getItem("theme") || "light";
    if (!savedTheme) {
        savedTheme = "light";
    }
    setTheme(savedTheme);

    if (themeToggle) {
        themeToggle.addEventListener("click", function () {
            var currentTheme = document.body.classList.contains("theme-dark")
                ? "dark"
                : "light";
            var nextTheme = currentTheme === "dark" ? "light" : "dark";
            localStorage.setItem("theme", nextTheme);
            setTheme(nextTheme);
        });
    }
});
