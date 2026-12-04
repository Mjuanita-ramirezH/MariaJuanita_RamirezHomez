document.addEventListener('click', function (evento) {
    const boton = evento.target.closest('.confirmar');
    if (boton && !confirm('¿Seguro que desea eliminar este registro?')) {
        evento.preventDefault();
    }
});

// Muestra los campos del aprendiz o del coordinador según el rol escogido
const selectRol = document.getElementById('id_rol');
if (selectRol) {
    const mostrarCampos = function () {
        const esCoordinador = selectRol.value === selectRol.dataset.coordinador;
        const hayRol = selectRol.value !== '';
        document.querySelectorAll('.solo-aprendiz').forEach(c => c.style.display = hayRol && !esCoordinador ? '' : 'none');
        document.querySelectorAll('.solo-coordinador').forEach(c => c.style.display = esCoordinador ? '' : 'none');
    };
    selectRol.addEventListener('change', mostrarCampos);
    mostrarCampos();
}

// Muestra el nombre del archivo escogido en el botón de subir archivo
const inputArchivo = document.getElementById('archivo');
if (inputArchivo) {
    inputArchivo.addEventListener('change', function () {
        const caja = inputArchivo.closest('.subir-archivo');
        const texto = document.getElementById('nombreArchivo');
        if (inputArchivo.files.length > 0) {
            texto.textContent = inputArchivo.files[0].name;
            caja.classList.add('subir-archivo--listo');
        } else {
            texto.textContent = 'Ningún archivo seleccionado';
            caja.classList.remove('subir-archivo--listo');
        }
    });
}
