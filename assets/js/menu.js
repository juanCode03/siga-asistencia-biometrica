document.getElementById('sidebarToggle').addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('open');
});

// abrir/cerrar el submenú de asistencias
function toggleSubmenu(event) {
    event.preventDefault();
    const li = event.target.closest('.has-submenu');
    li.classList.toggle('open');
}

// Cierra el submenú si haces clic fuera (opcional)
document.addEventListener('click', function(e) {
    const submenu = document.querySelector('.has-submenu');
    if (submenu && !submenu.contains(e.target) && submenu.classList.contains('open')) {
        submenu.classList.remove('open');
    }
});
document.addEventListener('DOMContentLoaded', function() {
    // Detecta si la URL contiene 'asistencias'
    if (location.pathname.includes('asistencias')) {
        const submenu = document.querySelector('.has-submenu');
        if (submenu) submenu.classList.add('open');
        // Marca la opción activa según la URL
        if (location.pathname.includes('empleado')) {
            document.querySelector('.submenu li:nth-child(1)').classList.add('active');
        } else if (location.pathname.includes('departamento')) {
            document.querySelector('.submenu li:nth-child(2)').classList.add('active');
        }
    }
});