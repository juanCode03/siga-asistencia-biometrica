// Obtiene la URL de la página actual
const currentUrl = window.location.href;

// Encuentra todos los enlaces dentro del menú lateral
const sidebarLinks = document.querySelectorAll(".sidebar ul li a");

// Recorre cada enlace para verificar si su href coincide con la URL actual
sidebarLinks.forEach((link) => {
  // Compara la URL del enlace con la URL de la página
  if (link.href === currentUrl) {
    // Si coinciden, agrega la clase 'active' a su elemento padre (<li>)
    link.parentNode.classList.add("active");
  }
});
