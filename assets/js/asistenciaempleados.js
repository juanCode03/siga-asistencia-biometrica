// Búsqueda en tiempo real usando AJAX con debounce
function debounce(fn, delay) {
    let timer = null;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}

async function buscarAsistenciaEmpleadoAjax(query) {
    try {
        const headers = { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' };
        const body = query ? 'consulta=' + encodeURIComponent(query) : '';
        const resp = await fetch('../core/models/buscar_asistenciaempleado.php', { method: 'POST', headers, body, credentials: 'same-origin' });
        if (!resp.ok) throw new Error('Network response not ok');
        const text = await resp.text();
        const tbody = document.querySelector('#tablaAsistenciaEmpleado tbody');
        if (tbody) tbody.innerHTML = text;
    } catch (err) {
        console.error('Error en búsqueda AJAX:', err);
    }
}

const debouncedBuscar = debounce(function (e) {
    const q = e.target.value.trim();
    buscarAsistenciaEmpleadoAjax(q === '' ? null : q);
}, 250);

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('buscarAsistenciaEmpleado');
    const btn = document.querySelector('.btn-buscar');
    if (input) input.addEventListener('input', debouncedBuscar);
    if (btn && input) btn.addEventListener('click', function () { buscarAsistenciaEmpleadoAjax(input.value.trim() || null); });
});

// Función para mostrar el historial de asistencias en una modal

// asistenciaempleados.js

function mostrarHistorial(idEmpleado) {
    document.getElementById("modal-historial").style.display = "block";

    // Guardar el ID del empleado en un campo oculto para usarlo al generar el reporte
    document.getElementById("id-empleado-historial").value = idEmpleado;

    // Opcional: Obtener el nombre del empleado para la modal
    const tabla = document.getElementById("tablaAsistenciaEmpleado");
    const fila = tabla.querySelector(`button[onclick="mostrarHistorial(${idEmpleado})"]`).closest("tr");
    const nombreEmpleado = fila.cells[1].textContent;
    document.getElementById("nombre-empleado-historial").textContent = nombreEmpleado;

    const historialSemanaContainer = document.getElementById("historial-semana-container");
    const historialMesContainer = document.getElementById("historial-mes-container");

    historialSemanaContainer.innerHTML = "<p>Cargando...</p>";
    historialMesContainer.innerHTML = "<p>Cargando...</p>";

    // Cargar historial de la semana
    fetch(`../core/models/get_historial_asistencia.php?id_empleado=${idEmpleado}&periodo=semana`, { credentials: 'same-origin' })
        .then(response => {
            if (!response.ok) {
                // Intentar leer el cuerpo para diagnóstico
                return response.text().then(text => {
                    throw new Error(`HTTP ${response.status}: ${text}`);
                });
            }
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                return response.text().then(text => { throw new Error('Respuesta no es JSON: ' + text); });
            }
            return response.json();
        })
        .then(data => {
            mostrarDatosEnModal(historialSemanaContainer, data);
        })
        .catch(error => {
            console.error("Error al cargar el historial de la semana:", error);
            historialSemanaContainer.innerHTML = `<p class="error-message">Hubo un problema. Inténtalo de nuevo.</p>`;
        });

    // Cargar historial del mes
    fetch(`../core/models/get_historial_asistencia.php?id_empleado=${idEmpleado}&periodo=mes`, { credentials: 'same-origin' })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => { throw new Error(`HTTP ${response.status}: ${text}`); });
            }
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                return response.text().then(text => { throw new Error('Respuesta no es JSON: ' + text); });
            }
            return response.json();
        })
        .then(data => {
            mostrarDatosEnModal(historialMesContainer, data);
        })
        .catch(error => {
            console.error("Error al cargar el historial del mes:", error);
            historialMesContainer.innerHTML = `<p class="error-message">Hubo un problema. Inténtalo de nuevo.</p>`;
        });
}

function mostrarDatosEnModal(container, data) {
    if (data.error) {
        container.innerHTML = `<p class="error-message">Error: ${data.error}</p>`;
        return;
    }
    if (data.length === 0) {
        container.innerHTML = `<p>No se encontraron asistencias en este periodo.</p>`;
        return;
    }

    let htmlContent = "<ul>";
    data.forEach(asistencia => {
        const horaEntrada = asistencia.hora_entrada ? `Entrada: ${asistencia.hora_entrada}` : '';
        const horaSalida = asistencia.hora_salida ? `Salida: ${asistencia.hora_salida}` : '';
        htmlContent += `<li><strong>${asistencia.fecha}</strong> - ${horaEntrada} ${horaSalida}</li>`;
    });
    htmlContent += "</ul>";
    container.innerHTML = htmlContent;
}

function cerrarHistorial() {
    document.getElementById("modal-historial").style.display = "none";
}

// **NUEVA FUNCIÓN para generar el reporte en Excel (CSV)**
function generarReporte(periodo) {
    const idEmpleado = document.getElementById("id-empleado-historial").value;

    if (!idEmpleado) {
        alert("ID de empleado no encontrado.");
        return;
    }

    // Construir la URL completa con el ID y el período.
    const url = `../core/models/generar_reporte_excel.php?id_empleado=${idEmpleado}&periodo=${periodo}`;

    // Abrir la URL en una nueva ventana para forzar la descarga del archivo.
    window.open(url, '_blank');
}

// Cierra la modal si el usuario hace clic fuera de ella
window.addEventListener("click", (event) => {
    const modal = document.getElementById("modal-historial");
    if (event.target === modal) {
        cerrarHistorial();
    }
});