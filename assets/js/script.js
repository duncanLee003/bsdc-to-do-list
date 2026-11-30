// assign constants 
const menuToggle = document.getElementById("menuToggle");
const sidebar = document.getElementById("sidebar");
const sidebarClose = document.getElementById("sidebarClose");

// opens sidebar
if (menuToggle && sidebar) {
    menuToggle.addEventListener("click", function() {
        sidebar.classList.toggle("open");
    });
}

// closes sidebar
if (sidebarClose && sidebar) {
    sidebarClose.addEventListener("click", function() {
        sidebar.classList.remove("open");
    });
}