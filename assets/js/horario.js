let filaEditando = null;

// Abrir modal para nuevo horario
function abrirModalNuevoHorario() {
    document.getElementById('modalHorarioNuevo').style.display = 'flex';
    document.getElementById('formHorarioNuevo').reset();
}

// Cerrar modal de nuevo horario
function cerrarModalHorarioNuevo() {
    document.getElementById('modalHorarioNuevo').style.display = 'none';
}

// Abrir modal para editar horario
function editarFila(btn) {
    filaEditando = btn.closest('tr');
    document.getElementById('modalHorarioEditar').style.display = 'flex';
    document.getElementById('horaEntradaEditar').value = filaEditando.cells[0].innerText;
    document.getElementById('horaSalidaEditar').value = filaEditando.cells[1].innerText;
}

// Cerrar modal de editar horario
function cerrarModalHorarioEditar() {
    document.getElementById('modalHorarioEditar').style.display = 'none';
    filaEditando = null;
}

// Guardar cambios al editar horario
function guardarHorarioEditar(event) {
    event.preventDefault();
    if (filaEditando) {
        filaEditando.cells[0].innerText = document.getElementById('horaEntradaEditar').value;
        filaEditando.cells[1].innerText = document.getElementById('horaSalidaEditar').value;
    }
    cerrarModalHorarioEditar();
}

// Eliminar horario de la tabla
function eliminarHorario(id_horario) {
    if (confirm("¿Estás seguro de eliminar este horario?")) {
        window.location.href = "../core/controllers/delete_horario.php?id_horario=" + id_horario;
    }
}

// Cerrar modales al hacer clic fuera del contenido
window.onclick = function(event) {
    const modalNuevo = document.getElementById('modalHorarioNuevo');
    const modalEditar = document.getElementById('modalHorarioEditar');
    if (event.target === modalNuevo) {
        cerrarModalHorarioNuevo();
    }
    if (event.target === modalEditar) {
        cerrarModalHorarioEditar();
    }
};