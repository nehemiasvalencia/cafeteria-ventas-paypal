document.addEventListener('DOMContentLoaded', function () {
    const datatablesSimple = new simpleDatatables.DataTable("#datatablesSimple", {

        perPage: 5, 
        perPageSelect: [5],
        labels: {
            placeholder: "Buscar...",
            perPage: "Registros por página",
            noRows: "No se encontraron registros",
            info: "Mostrando {start} a {end} de {rows} registros",
        },
    });
});


