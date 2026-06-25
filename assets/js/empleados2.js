const openModal = document.querySelector(".btn-nuevo");
const modalEmpleado = document.querySelector(".modal-empleado");
const closeModal = document.querySelector(".cerrar-modal");

openModal.addEventListener("click", (e) => {
  e.preventDefault();
  modalEmpleado.classList.add("activo");
});

closeModal.addEventListener("click", (e) => {
  e.preventDefault();
  modalEmpleado.classList.remove("activo");
});

// Modificar empleado (abrir modal con datos)
function modificarEmpleado(id_empleado) {
  // Redirige a la misma página (o a una específica de edición) con el ID del empleado
  window.location.href =
    "../php/edicion/update_empleado.php?id_empleado=" + id_empleado;
}

// Eliminar empleado
function eliminarEmpleado(id_empleado) {
  if (
    confirm(
      "¿Esta seguro que quiere eliminar este empleado? Esta acción no se puede deshacer."
    )
  ) {
    //redirigir al scrip PHP de eliminación, pasando el ID del empleado
    window.location.href =
      "../php/edicion/delete_empleado.php?id_empleado=" + id_empleado;
  }
}