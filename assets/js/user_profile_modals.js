(function(){
  // Espera a que el DOM esté listo
  document.addEventListener('DOMContentLoaded', function() {
    const data = window.USER_PROFILE_DATA || {};

    const btnEdit = document.getElementById('btnOpenEditProfile');
    const btnPwd = document.getElementById('btnOpenChangePwd');
    const modalEdit = document.getElementById('modalEditProfile');
    const modalPwd = document.getElementById('modalChangePwd');
    const closeEdit = document.getElementById('closeEditProfile');
    const closePwd = document.getElementById('closeChangePwd');

    if (btnEdit && modalEdit) {
      btnEdit.addEventListener('click', function() {
        const nombreInput = document.getElementById('profileNombreCompleto');
        const usuarioInput = document.getElementById('profileUsuario');
        if (nombreInput) nombreInput.value = data.nombre_completo || '';
        if (usuarioInput) usuarioInput.value = data.nombre_usuario || '';
        modalEdit.classList.add('activo');
      });
    }

    if (btnPwd && modalPwd) {
      btnPwd.addEventListener('click', function() {
        const current = document.getElementById('currentPassword');
        const nw = document.getElementById('newPassword');
        const conf = document.getElementById('confirmPassword');
        if (current) current.value = '';
        if (nw) nw.value = '';
        if (conf) conf.value = '';
        modalPwd.classList.add('activo');
      });
    }

    if (closeEdit && modalEdit) closeEdit.addEventListener('click', function(){ modalEdit.classList.remove('activo'); });
    if (closePwd && modalPwd) closePwd.addEventListener('click', function(){ modalPwd.classList.remove('activo'); });

    window.addEventListener('click', function(e){
      if (e.target === modalEdit) modalEdit.classList.remove('activo');
      if (e.target === modalPwd) modalPwd.classList.remove('activo');
    });

    // Validación simple para cambio de contraseña
    const formChange = document.getElementById('formChangePwd');
    if (formChange) {
      formChange.addEventListener('submit', function(e){
        const newP = document.getElementById('newPassword')?.value || '';
        const conf = document.getElementById('confirmPassword')?.value || '';
        if (newP !== conf) {
          e.preventDefault();
          alert('La nueva contraseña y su confirmación no coinciden.');
        }
      });
    }

    // Mostrar/ocultar contraseñas dentro del modal de cambio de contraseña
    const showChk = document.getElementById('showPwdProfile');
    if (showChk) {
      const pwdFields = [
        document.getElementById('currentPassword'),
        document.getElementById('newPassword'),
        document.getElementById('confirmPassword')
      ].filter(Boolean);

      showChk.addEventListener('change', function() {
        const t = showChk.checked ? 'text' : 'password';
        pwdFields.forEach(f => f.type = t);
      });
    }
  });
})();
