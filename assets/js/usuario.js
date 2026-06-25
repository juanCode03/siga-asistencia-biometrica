let filaEditandoUsuario = null;

function abrirModalNuevoUsuario() {
  filaEditandoUsuario = null;
  document.getElementById("tituloModalUsuario").innerText = "Nuevo usuario";
  document.getElementById("editIdUsuario").value = "";
  document.getElementById("nombreCompleto").value = "";
  document.getElementById("usuarioNombre").value = "";
  document.getElementById("usuarioRol").value = "";
  document.getElementById("usuarioDepartamento").value = "";
  const pwdInput = document.getElementById("password");
  const changeWrap = document.getElementById('changePwdWrap');
  const changeChk = document.getElementById('changePwdCheckbox');
  pwdInput.value = "";
  pwdInput.required = true; // obligatorio al crear nuevo usuario
  pwdInput.disabled = false;
  if (changeWrap) changeWrap.style.display = 'none';
  if (changeChk) changeChk.checked = false;
  document.getElementById("modalUsuario").classList.add("activo");
}

function cerrarModalUsuario() {
  document.getElementById("modalUsuario").classList.remove("activo");
  filaEditandoUsuario = null;
}

// modificar Usuario
function modificarUsuario(btn) {
  filaEditandoUsuario = btn.closest("tr");
  document.getElementById("tituloModalUsuario").innerText = "Modificar usuario";

  const idUsuario = btn.dataset.idUsuario;
  const nombreCompleto = btn.dataset.nombreCompleto;
  const nombreUsuario = btn.dataset.nombreUsuario;
  const idRol = btn.dataset.idRol;
  const departamento = btn.dataset.departamento;

  document.getElementById("editIdUsuario").value = idUsuario;
  document.getElementById("nombreCompleto").value = nombreCompleto;
  document.getElementById("usuarioNombre").value = nombreUsuario;
  document.getElementById("usuarioRol").value = idRol;
  document.getElementById("usuarioDepartamento").value = departamento;
  // No rellenar la contraseña en edición. Dejar vacío para mantener la existente.
  const pwdInput2 = document.getElementById("password");
  pwdInput2.value = "";
  pwdInput2.required = false; // al editar, la contraseña no es obligatoria
  // Mostrar la casilla de "Cambiar contraseña" y desactivar el input hasta que se marque
  const changeWrap2 = document.getElementById('changePwdWrap');
  const changeChk2 = document.getElementById('changePwdCheckbox');
  if (changeWrap2) changeWrap2.style.display = 'flex';
  if (changeChk2) {
    changeChk2.checked = false;
    pwdInput2.disabled = true;
    changeChk2.onchange = function() {
      if (changeChk2.checked) {
        pwdInput2.disabled = false;
        pwdInput2.required = true;
      } else {
        pwdInput2.disabled = true;
        pwdInput2.required = false;
        pwdInput2.value = '';
      }
    };
  }
  document.getElementById("modalUsuario").classList.add("activo");
}

// mostrar contraseña
const pwd = document.getElementById("password");
const chk = document.getElementById("visible");

chk.onchange = function (e) {
    pwd.type = chk.checked ? "text" : "password";
}

// eliminar Usuario

function eliminarUsuario(id_usuario) {
  if (
    confirm(
      "¿Esta seguro que quiere eliminar este empleado? Esta acción no se puede deshacer."
    )
  ) {
    // Redirigir al script PHP de eliminación, pasando el ID del usuario.
    // Usamos una ruta absoluta desde la raíz del proyecto para evitar errores
    // por rutas relativas cuando la página se sirve desde distintas carpetas.
    window.location.href =
      "/corpoguaica/core/controllers/delete_usuario.php?id_usuario=" + id_usuario;
  }
}