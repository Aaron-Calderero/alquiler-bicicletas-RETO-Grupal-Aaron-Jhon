function actualizarCatalogo(grid, tarjetas, modelo, orden, soloDisponibles,sinResultados, estadoAria) {
    const visibles = [];

    for(const tarjeta of tarjetas) {
        tarjeta.classList.add("bike-card--hidden");

        const coincidenciaModelo = modelo === "all" || tarjeta.dataset.model === modelo;
        const coincidenciaEstado = !soloDisponibles || tarjeta.dataset.status === "available"

        if(coincidenciaModelo && coincidenciaEstado) {
            visibles.push(tarjeta)
        }

    }

    if(orden === "asc") {
        visibles.sort((a, b) => a.dataset.price - b.dataset.price);
    } else if(orden === "desc") {
        visibles.sort((a, b) => b.dataset.price - a.dataset.price);
    }

    for(const tarjeta of visibles) {
        tarjeta.classList.remove("bike-card--hidden");
        grid.appendChild(tarjeta);
    }

    if(sinResultados) {
        sinResultados.classList.toggle("bike-section__empty--hidden", visibles.length > 0)
    }

    if(estadoAria) {
        estadoAria.textContent = visibles.length === 1 ? "Mostrando 1 bicicleta" : `Mostrando ${visibles.length} bicicletas`
    }

}

export function initCatalogo() {

    const listaBikes = document.getElementById("bike-grid");

    if(!listaBikes) {
        return;
    }

    const selectModelo = document.getElementById("filter-model");
    const selectOrden = document.getElementById("sort-price");
    const checkDisponibles = document.getElementById("filter-available");
    const sinResultados = document.getElementById("no-results");
    const tarjetas = [...listaBikes.querySelectorAll(".bike-card")];
    const estadoAria = document.getElementById("catalog-status");

    const manejarCambio = () => {
        actualizarCatalogo(listaBikes, tarjetas, selectModelo.value, selectOrden.value, checkDisponibles.checked, sinResultados, estadoAria);
    };

    selectModelo?.addEventListener("change", manejarCambio);
    selectOrden?.addEventListener("change", manejarCambio);
    checkDisponibles?.addEventListener("change", manejarCambio);
}
