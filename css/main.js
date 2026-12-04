document.addEventListener('click', function (evento) {
    const boton = evento.target.closest('.confirmar');
    if (boton && !confirm('¿Seguro que desea eliminar este registro?')) {
        evento.preventDefault();
    }
});
