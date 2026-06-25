let filaEditandoCargo = null;

function abrirModalNuevoCargo() {
    filaEditandoCargo = null;
    document.getElementById('tituloModalCargo').innerText = "Nuevo cargo";
    document.getElementById('cargoCargo').value = "";
    document.getElementById('modalCargo').classList.add('activo');
}

function cerrarModalCargo() {
    document.getElementById('modalCargo').classList.remove('activo');
    filaEditandoCargo = null;
}

function guardarCargo(event) {
    event.preventDefault();
    const cedula = document.getElementById('cedulaCargo').value;
    const nombre = document.getElementById('nombreCargo').value;
    const cargo = document.getElementById('cargoCargo').value;
    const departamento = document.getElementById('departamentoCargo').value;
    const tabla = document.getElementById('tablaCargo').getElementsByTagName('tbody')[0];

    if (filaEditandoCargo) {
        filaEditandoCargo.cells[0].innerText = cedula;
        filaEditandoCargo.cells[1].innerText = nombre;
        filaEditandoCargo.cells[2].innerText = cargo;
        filaEditandoCargo.cells[3].innerText = departamento;
    } else {
        const nuevaFila = tabla.insertRow();
        nuevaFila.innerHTML = `
            <td>${cedula}</td>
            <td>${nombre}</td>
            <td>${cargo}</td>
            <td>${departamento}</td>
            <td>
                <button class="btn-editar" onclick="modificarCargo(this)">
                    <i class="fa fa-pen"></i> Modificar
                </button>
                <button class="btn-eliminar" onclick="eliminarCargo(this)">
                    <i class="fa fa-trash"></i> Eliminar
                </button>
            </td>
        `;
    }
    cerrarModalCargo();
    document.getElementById('formCargo').reset();
}

function modificarCargo(btn) {
    filaEditandoCargo = btn.closest('tr');
    document.getElementById('tituloModalCargo').innerText = "Modificar cargo";
    document.getElementById('cedulaCargo').value = filaEditandoCargo.cells[0].innerText;
    document.getElementById('nombreCargo').value = filaEditandoCargo.cells[1].innerText;
    document.getElementById('cargoCargo').value = filaEditandoCargo.cells[2].innerText;
    document.getElementById('departamentoCargo').value = filaEditandoCargo.cells[3].innerText;
    document.getElementById('modalCargo').classList.add('activo');
}

//eliminar cargo de la base de datos
function eliminarCargo(id_cargo) {
    if (confirm("¿Estás seguro de eliminar este cargo?")) {
        window.location.href = "../core/controllers/delete_cargo.php?id_cargo=" + id_cargo;        
    }
}