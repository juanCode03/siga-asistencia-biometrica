function cargarRegistros() {
    fetch("controllers/simulador_controller.php?action=cargar&_=" + Date.now(), { cache: 'no-store' })
        .then(r => r.text())
        .then(d => document.getElementById("tablaRegistros").innerHTML = d)
        .catch(err => console.error('Error cargando registros:', err));
}

function actualizarGrafico() {
    fetch("controllers/simulador_controller.php?action=grafico&_=" + Date.now(), { cache: 'no-store' })
        .then(async (r) => {
            const ct = r.headers.get('content-type') || '';
            if (!r.ok) {
                const text = await r.text();
                console.error('Error cargando gráfico, status:', r.status, text);
                return;
            }
            if (ct.indexOf('application/json') === -1) {
                // Respuesta inesperada (posible HTML con error/redirect)
                const text = await r.text();
                console.error('Respuesta no JSON para grafico_registros.php:', text);
                return;
            }
            try {
                const d = await r.json();
                chart.data.datasets[0].data = [d.entradas, d.salidas];
                chart.update();
            } catch (err) {
                const text = await r.text();
                console.error('Error parseando JSON del gráfico:', err, text);
            }
        })
        .catch(err => console.error('Error cargando gráfico (fetch):', err));
}

cargarRegistros();
setInterval(() => { cargarRegistros(); actualizarGrafico(); }, 2000);

// Proteger creación del chart para evitar redeclaración si el script
// se incluye más de una vez (evita 'Identifier "ctx" has already been declared')
var chart = window.simuladorChart || null;
if (!chart) {
    const canvas = document.getElementById("grafico");
    if (canvas && canvas.getContext) {
        const ctx = canvas.getContext("2d");
        chart = new Chart(ctx, {
            type: "bar",
            data: {
                labels: ["Entradas", "Salidas"],
                datasets: [{ label: "Marcajes", data: [0, 0] }]
            }
        });
        window.simuladorChart = chart;
    } else {
        console.error('Canvas #grafico no encontrado o no soportado');
    }
}

function showMessage(type, text) {
    const c = document.createElement('div');
    c.textContent = text;
    c.classList.add('sim-msg');
    c.classList.add('mensaje');
    if (type === 'success') c.classList.add('mensaje-success');
    else c.classList.add('mensaje-error');
    const container = document.querySelector('.container');
    // limpiar mensajes iguales previos
    const prev = container.querySelectorAll('.sim-msg');
    prev.forEach(p => { if (p.textContent === text) p.remove(); });
    container.insertBefore(c, container.firstChild);
    setTimeout(() => c.remove(), 4000);
}

function clearMessages() {
    const container = document.querySelector('.container');
    if (!container) return;
    const prev = container.querySelectorAll('.sim-msg');
    prev.forEach(p => p.remove());
}

// Prepend registro sin recargar
function prependRegistro(nombre, tipo, hora, fecha) {
    const container = document.getElementById('tablaRegistros');
    if (!container) return;
    const table = container.querySelector('table');
    if (!table) { cargarRegistros(); return; }
    const tbody = table.querySelector('tbody');
    if (!tbody) { cargarRegistros(); return; }
    const tr = document.createElement('tr');
    const tdHora = document.createElement('td'); tdHora.textContent = hora;
    const tdNombre = document.createElement('td'); tdNombre.textContent = nombre || 'Sin nombre';
    const tdTipo = document.createElement('td');
    const span = document.createElement('span');
    if (tipo.toLowerCase() === 'entrada') { span.className = 'badge-entrada'; span.textContent = 'ENTRADA'; }
    else { span.className = 'badge-salida'; span.textContent = 'SALIDA'; }
    tdTipo.appendChild(span);
    const tdFecha = document.createElement('td'); tdFecha.className = 'small'; tdFecha.textContent = fecha;
    tr.appendChild(tdHora); tr.appendChild(tdNombre); tr.appendChild(tdTipo); tr.appendChild(tdFecha);
    if (tbody.children.length === 1 && tbody.children[0].children.length === 1) tbody.innerHTML = '';
    tbody.insertBefore(tr, tbody.firstChild);
}

// Enviar marcaje por AJAX
async function enviarMarcajeAJAX(id_empleado, tipo) {
    console.log('enviarMarcajeAJAX ->', id_empleado, tipo);
    const fd = new FormData();
    fd.append('id_empleado', id_empleado);
    fd.append('tipo', tipo);
    // deshabilitar botones mientras se procesa
    const btnEntrada = document.querySelector('button[name="accion"][value="ENTRADA"]');
    const btnSalida = document.querySelector('button[name="accion"][value="SALIDA"]');
    if (btnEntrada) btnEntrada.disabled = true;
    if (btnSalida) btnSalida.disabled = true;
    try {
        const res = await fetch('controllers/simulador_controller.php?action=registrar', { method: 'POST', body: fd });
        console.log('registrar_ajax.php response status:', res.status);
        const ct = res.headers.get('content-type') || '';
        let json = null;
        if (res.ok && ct.indexOf('application/json') !== -1) {
            try {
                json = await res.json();
            } catch (err) {
                const txt = await res.text();
                console.error('Error parseando JSON de registrar_ajax.php:', err, txt);
                showMessage('error', 'Respuesta inválida del servidor');
            }
        } else {
            const txt = await res.text();
            console.error('Respuesta no JSON/OK de registrar_ajax.php:', res.status, txt);
            showMessage('error', 'Respuesta inesperada del servidor');
        }
        if (json && json.status === 'success') {
                const r = json.registro;
                prependRegistro(r.nombre, r.tipo, r.hora, r.fecha);
                // actualizar grafico local
                if (r.tipo === 'entrada') chart.data.datasets[0].data[0] = (chart.data.datasets[0].data[0] || 0) + 1;
                else chart.data.datasets[0].data[1] = (chart.data.datasets[0].data[1] || 0) + 1;
                chart.update();
                showMessage('success', json.message || 'Marcaje registrado');
                // refrescar datos del servidor inmediatamente (cache-busted)
                cargarRegistros();
                actualizarGrafico();
                // reactivar botones
                if (btnEntrada) btnEntrada.disabled = false;
                if (btnSalida) btnSalida.disabled = false;
        } else {
            showMessage('error', json.message || 'Error al registrar');
            // refrescar por seguridad
            setTimeout(() => { cargarRegistros(); actualizarGrafico(); }, 500);
                if (btnEntrada) btnEntrada.disabled = false;
                if (btnSalida) btnSalida.disabled = false;
        }
    } catch (err) {
        showMessage('error', 'Error de red: ' + err.message);
            const btnEntrada = document.querySelector('button[name="accion"][value="ENTRADA"]');
            const btnSalida = document.querySelector('button[name="accion"][value="SALIDA"]');
            if (btnEntrada) btnEntrada.disabled = false;
            if (btnSalida) btnSalida.disabled = false;
    }
}

// Interceptar clicks de botones ENTRADA / SALIDA
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.querySelector('select[name="empleado"]');
    // Poblar select desde datos inyectados por PHP si están disponibles
    if (window.simuladorServer && Array.isArray(window.simuladorServer.empleados)) {
        const lista = window.simuladorServer.empleados;
        if (sel) {
            // limpiar opciones excepto la primera
            sel.innerHTML = '<option value="">-- Seleccione --</option>';
            lista.forEach(emp => {
                const opt = document.createElement('option');
                opt.value = emp.id;
                opt.textContent = emp.nombre_completo || ('Empleado ' + emp.id);
                sel.appendChild(opt);
            });
        }
    }
    if (sel) sel.addEventListener('change', () => { clearMessages(); });
    const btnEntrada = document.querySelector('button[name="accion"][value="ENTRADA"]');
    const btnSalida = document.querySelector('button[name="accion"][value="SALIDA"]');
    if (btnEntrada) btnEntrada.addEventListener('click', (e) => {
        console.log('btnEntrada click');
        e.preventDefault();
        const id = sel ? sel.value : '';
        if (!id) { showMessage('error', 'Seleccione un empleado'); return; }
        enviarMarcajeAJAX(id, 'ENTRADA');
    });
    if (btnSalida) btnSalida.addEventListener('click', (e) => {
        console.log('btnSalida click');
        e.preventDefault();
        const id = sel ? sel.value : '';
        if (!id) { showMessage('error', 'Seleccione un empleado'); return; }
        enviarMarcajeAJAX(id, 'SALIDA');
    });
});
