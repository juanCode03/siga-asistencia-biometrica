// Función para mostrar y ocultar la modal
function mostrarModal() {
  document.getElementById("modal-empleados").style.display = "block";
}

function cerrarModal() {
  document.getElementById("modal-empleados").style.display = "none";
}

// Función para cargar empleados según el tipo (a tiempo hoy, a tiempo mes, tarde hoy)
function cargarEmpleados(tipo) {
  mostrarModal();
  const container = document.getElementById("lista-empleados-container");
  container.innerHTML = "<p>Cargando lista...</p>";

  fetch(`../core/models/get_empleados.php?tipo=${tipo}`)
    .then((response) => {
      if (!response.ok) {
        throw new Error("Respuesta del servidor no fue OK");
      }
      return response.json();
    })
    .then((data) => {
      if (data.error) {
        container.innerHTML = `<p class="error-message">Error: ${data.error}</p>`;
        return;
      }
      if (data.length === 0) {
        container.innerHTML =
          "<p>No se encontraron empleados para esta categoría.</p>";
        return;
      }

      // Construye la lista HTML
      let htmlContent = "<ul>";
      data.forEach((empleado) => {
        htmlContent += `<li><strong>${empleado.nombre_completo}</strong> - Fecha: ${empleado.fecha} - Hora: ${empleado.primera_entrada}</li>`;
      });
      htmlContent += "</ul>";

      container.innerHTML = htmlContent;
    })
    .catch((error) => {
      console.error("Error al obtener los datos:", error);
      container.innerHTML = `<p class="error-message">Hubo un problema al cargar los datos. Inténtalo de nuevo.</p>`;
    });
}

// Agrega los listeners de eventos a los banners
document.addEventListener("DOMContentLoaded", function () {
  // Cargar los datos de la gráfica
  fetch("../core/models/datos_grafica.php") 
    .then((response) => response.json())
    .then((data) => {
      const ctx = document.getElementById("grafica-mensual").getContext("2d");
      new Chart(ctx, {
        type: "bar",
        data: {
          labels: data.labels,
          datasets: [
            {
              label: "Empleados a tiempo",
              data: data.a_tiempo,
              backgroundColor: "#009e60",
            },
            {
              label: "Empleados tarde",
              data: data.tarde,
              backgroundColor: "#e53935",
            },
          ],
        },
        option: {
          responsive: true,
          plugins: {
            legend: { display: true },
          },
        },
      });
    })
    .catch((error) => console.error("Error al cargar la gráfica:", error));

  // Polling de estadísticas para actualizar contadores en tiempo real
  async function fetchEstadisticas() {
    try {
      const res = await fetch('../core/models/estadisticas.php?_=' + Date.now(), { cache: 'no-store' });
      if (res.status === 401) {
        // Sesión expirada: mostrar aviso y redirigir al login
        let statusEl = document.getElementById('estadisticas-status');
        if (!statusEl) {
          statusEl = document.createElement('div');
          statusEl.id = 'estadisticas-status';
          statusEl.style.position = 'fixed';
          statusEl.style.right = '12px';
          statusEl.style.bottom = '12px';
          statusEl.style.padding = '8px 14px';
          statusEl.style.background = '#b71c1c';
          statusEl.style.color = '#fff';
          statusEl.style.fontSize = '15px';
          statusEl.style.borderRadius = '8px';
          statusEl.style.zIndex = 9999;
          document.body.appendChild(statusEl);
        }
        statusEl.textContent = 'Sesión expirada. Redirigiendo al login...';
        setTimeout(function() {
          window.location.href = '../views/login.php';
        }, 1800);
        return;
      }
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();
      console.debug('fetchEstadisticas ->', data);
      // indicador visual pequeño en la página para depuración
      let statusEl = document.getElementById('estadisticas-status');
      if (!statusEl) {
        statusEl = document.createElement('div');
        statusEl.id = 'estadisticas-status';
        statusEl.style.position = 'fixed';
        statusEl.style.right = '12px';
        statusEl.style.bottom = '12px';
        statusEl.style.padding = '6px 10px';
        statusEl.style.background = 'rgba(0,0,0,0.6)';
        statusEl.style.color = '#fff';
        statusEl.style.fontSize = '12px';
        statusEl.style.borderRadius = '6px';
        statusEl.style.zIndex = 9999;
        document.body.appendChild(statusEl);
      }
      statusEl.textContent = 'Última actualización: ' + new Date().toLocaleTimeString();
      // Actualizar DOM si existen los elementos
      const te = document.getElementById('total-empleados');
      const am = document.getElementById('atiempo-mes');
      const ah = document.getElementById('atiempo-hoy');
      const th = document.getElementById('tarde-hoy');
      if (te) {
        if (te.textContent !== String(data.total_empleados)) console.debug('total-empleados changed', te.textContent, '=>', data.total_empleados);
        te.textContent = data.total_empleados ?? te.textContent;
      }
      if (am) {
        if (am.textContent !== String(data.atiempo_mes)) console.debug('atiempo-mes changed', am.textContent, '=>', data.atiempo_mes);
        am.textContent = data.atiempo_mes ?? am.textContent;
      }
      if (ah) {
        if (ah.textContent !== String(data.atiempo_hoy)) console.debug('atiempo-hoy changed', ah.textContent, '=>', data.atiempo_hoy);
        ah.textContent = data.atiempo_hoy ?? ah.textContent;
      }
      if (th) {
        if (th.textContent !== String(data.tarde_hoy)) console.debug('tarde-hoy changed', th.textContent, '=>', data.tarde_hoy);
        th.textContent = data.tarde_hoy ?? th.textContent;
      }
    } catch (err) {
      console.error('Error cargando estadísticas:', err);
    }
  }

  // Primera carga y posterior polling cada 5 segundos
  fetchEstadisticas();
  setInterval(fetchEstadisticas, 5000);

  // Asigna el evento de cerrar a la 'X' de la modal (sólo si existe)
  const closeBtn = document.querySelector(".close-button");
  if (closeBtn) closeBtn.addEventListener("click", cerrarModal);

  // Cierra la modal si el usuario hace clic fuera de ella
  window.addEventListener("click", (event) => {
    const modal = document.getElementById("modal-empleados");
    if (event.target === modal) {
      cerrarModal();
    }
  });

  // Asigna la función a los banners (si existen)
  const bannerAtiempoMes = document.querySelector('.a-tiempo-mes');
  if (bannerAtiempoMes) bannerAtiempoMes.addEventListener('click', () => cargarEmpleados('atiempo_mes'));
  const bannerAtiempoHoy = document.querySelector('.a-tiempo-hoy');
  if (bannerAtiempoHoy) bannerAtiempoHoy.addEventListener('click', () => cargarEmpleados('atiempo_hoy'));
  const bannerTardeHoy = document.querySelector('.tarde-hoy');
  if (bannerTardeHoy) bannerTardeHoy.addEventListener('click', () => cargarEmpleados('tarde_hoy'));
});
