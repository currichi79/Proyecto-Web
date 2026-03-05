function congelar() {
    document.getElementById('inicio').disabled = true;
    cont = 0;
    document.getElementById('mensaje').textContent = "Has intentado demasiadas veces. Espera 30 segundos.";
    setTimeout(() => {
        document.getElementById('inicio').disabled = false;
        document.getElementById('mensaje').textContent = "";
    }, 30000);
}
function intentos() {
    cont++;
    if (cont > 3) {
        alert("Has intentado demasiadas veces la contraseña");
        congelar();
    }
}