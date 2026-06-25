// Búsqueda en tiempo real con filtro por departamento (AJAX + debounce)
function debounce(fn, delay) {
    let timer = null;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}

async function buscarAsistenciaDepartamentoAjax(departamento, consulta) {
    try {
        const headers = { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' };
        const params = [];
        if (departamento) params.push('departamento=' + encodeURIComponent(departamento));
        if (consulta) params.push('consulta=' + encodeURIComponent(consulta));
        const body = params.join('&');

        const resp = await fetch('../core/models/buscar_asistenciadepartamento.php', { method: 'POST', headers, body, credentials: 'same-origin' });
        if (!resp.ok) throw new Error('Network response not ok');
        const text = await resp.text();
        const tbody = document.querySelector('#tablaAsistenciaDepartamento tbody');
        if (tbody) tbody.innerHTML = text;
    } catch (err) {
        console.error('Error buscarAsistenciaDepartamentoAjax:', err);
    }
}

const debouncedBuscarDepto = debounce(function () {
    const dept = document.getElementById('departamentoSelect').value || null;
    const q = document.getElementById('buscarDepartamento').value.trim() || null;
    buscarAsistenciaDepartamentoAjax(dept, q);
}, 250);

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('buscarDepartamento');
    const select = document.getElementById('departamentoSelect');
    const btn = document.querySelector('.btn-buscar');

    if (input) input.addEventListener('input', debouncedBuscarDepto);
    if (select) select.addEventListener('change', debouncedBuscarDepto);
    if (btn) btn.addEventListener('click', function () { buscarAsistenciaDepartamentoAjax(select.value || null, input.value.trim() || null); });
});