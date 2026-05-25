/* =========================
   GUARDAR FAVORITO
========================= */

function guardarFavorito(){

    let nombre = prompt(
        'Nombre del filtro favorito'
    );

    if(!nombre) return;

    const favoritos = JSON.parse(
        localStorage.getItem('favoritos')
    ) || [];

    favoritos.push({

        nombre: nombre,

        query: window.location.search
    });

    localStorage.setItem(
        'favoritos',
        JSON.stringify(favoritos)
    );

    cargarFavoritos();

    alert('Filtro guardado');
}

/* =========================
   CARGAR FAVORITOS
========================= */

function cargarFavoritos(){

    const favoritos = JSON.parse(
        localStorage.getItem('favoritos')
    ) || [];

    const lista = document.getElementById(
        'favoritos-lista'
    );

    if(!lista) return;

    lista.innerHTML = '';

    favoritos.forEach((favorito, index) => {

        lista.innerHTML += `

            <div class="favorite-item">

                <a href="index.php${favorito.query}">
                    ⭐ ${favorito.nombre}
                </a>

                <button onclick="eliminarFavorito(${index})">
                    ✕
                </button>

            </div>

        `;
    });
}

/* =========================
   ELIMINAR FAVORITO
========================= */

function eliminarFavorito(index){

    const favoritos = JSON.parse(
        localStorage.getItem('favoritos')
    ) || [];

    favoritos.splice(index, 1);

    localStorage.setItem(
        'favoritos',
        JSON.stringify(favoritos)
    );

    cargarFavoritos();
}

/* =========================
   TOGGLE FILTROS
========================= */

function toggleFiltros(){

    const filtros = document.getElementById(
        'filters-container'
    );

    filtros.classList.toggle('hidden-filters');
}

/* =========================
   INIT
========================= */

window.onload = () => {

    cargarFavoritos();
}