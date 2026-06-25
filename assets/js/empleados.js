let filaEditandoEmpleado = null;

// //Mostrar modal para nuevo empleado
function mostrarModalEmpleado() {
  filaEditandoEmpleado = null;
  document.getElementById("editIdEmpleado").value = "";
  document.getElementById("cedula").value = "";
  document.getElementById("nuevoNombre").value = "";
  document.getElementById("nuevoCargo").value = "";
  document.getElementById("departamento").value = "";
  document.getElementById("nuevoHorario").value = "";
  document.getElementById("nuevoMiembroDesde").value = "";
  document.getElementById("nuevoContacto").value = "";
  document.getElementById("estado").value = "";
  document.getElementById("modalEmpleado").classList.add("activo");
}

// Cerrar modal
function cerrarModalEmpleado() {
  document.getElementById("modalEmpleado").classList.remove("activo");
  filaEditandoEmpleado = null;
}

// Modificar empleado
function modificarEmpleado(btn) {
  filaEditandoEmpleado = btn.closest("tr");
  document.getElementById("tituloModalEmpleado").innerText =
    "Modificar Empleado";

  const idEmpleado = btn.dataset.idEmpleado;
  const cedula = btn.dataset.cedula;
  const nombreCompleto = btn.dataset.nombreCompleto;
  // Los atributos enviados por el servidor son data-id-cargo, data-id-departamento, data-id-horario
  const cargo = btn.dataset.idCargo;
  const nombreDepartamento = btn.dataset.idDepartamento;
  const horario = btn.dataset.idHorario;
  const fechaIngreso = btn.dataset.fechaIngreso;
  const contacto = btn.dataset.contacto;
  const estado = btn.dataset.estado;

  document.getElementById("editIdEmpleado").value = idEmpleado;
  document.getElementById("cedula").value = cedula;
  document.getElementById("nuevoNombre").value = nombreCompleto;
  document.getElementById("nuevoCargo").value = cargo;
  document.getElementById("departamento").value = nombreDepartamento;
  document.getElementById("nuevoHorario").value = horario;
  document.getElementById("nuevoMiembroDesde").value = fechaIngreso;
  document.getElementById("nuevoContacto").value = contacto;
  document.getElementById("estado").value = estado;
  document.getElementById("modalEmpleado").classList.add("activo");
}

// Buscar empleados en tiempo real (AJAX) con debounce
function debounce(fn, delay) {
  let timer = null;
  return function (...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}

async function buscarEmpleadosAjax(consulta) {
  try {
    const headers = {
      'X-Requested-With': 'XMLHttpRequest',
      'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
    };

    const body = consulta ? 'consulta=' + encodeURIComponent(consulta) : '';

    const resp = await fetch('../core/models/buscar_empleados.php', {
      method: 'POST',
      headers: headers,
      body: body
    });

    if (!resp.ok) throw new Error('Network response was not ok');

    const text = await resp.text();

    // Insertar filas devueltas en el tbody; si no existe la tabla, reemplazar el contenedor
    const tbody = document.querySelector('#tablaEmpleados tbody');
    if (tbody) {
      tbody.innerHTML = text;
    } else {
      const cont = document.querySelector('.contenedor-tabla');
      if (cont) cont.innerHTML = text;
    }
  } catch (err) {
    console.error('buscarEmpleadosAjax error:', err);
  }
}

const debouncedBuscar = debounce(function (e) {
  const valor = e.target.value.trim();
  buscarEmpleadosAjax(valor === '' ? null : valor);
}, 250);

document.addEventListener('DOMContentLoaded', function () {
  const inputBuscar = document.getElementById('buscarEmpleado');
  const btnBuscar = document.querySelector('.btn-buscar');

  if (inputBuscar) {
    inputBuscar.addEventListener('input', debouncedBuscar);
  }

  if (btnBuscar && inputBuscar) {
    btnBuscar.addEventListener('click', function () {
      buscarEmpleadosAjax(inputBuscar.value.trim() || null);
    });
  }
});

// Eliminar empleado
function eliminarEmpleado(id_empleado) {
  if (
    confirm(
      "¿Esta seguro que quiere eliminar este empleado? Esta acción no se puede deshacer."
    )
  ) {
    //redirigir al scrip PHP de eliminación, pasando el ID del empleado
    window.location.href =
      "../core/controllers/delete_empleado.php?id_empleado=" + id_empleado;
  }
}
