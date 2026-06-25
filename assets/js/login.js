const year = document.querySelector('#current-year');
year.innerHTML = new Date().getFullYear();

const pwd = document.getElementById("password");
const chk = document.getElementById("visible");

chk.onchange = function (e) {
    pwd.type = chk.checked ? "text" : "password";
}