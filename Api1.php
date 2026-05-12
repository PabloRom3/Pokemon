<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
    background-color: beige;
    margin: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
}

header {
    background-color: #cb5f5d;
    color: white;
    width: 100%;
    padding: 2rem 0;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.search-container {
    margin-top: 1rem;
}

input {
    padding: 10px;
    border-radius: 5px;
    border: none;
    width: 200px;
}

button {
    padding: 10px 20px;
    border-radius: 5px;
    border: none;
    background-color: #333;
    color: white;
    cursor: pointer;
}

.card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    margin-top: 2rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    text-align: center;
    min-width: 300px;
}

.pokemon-img {
    width: 150px;
    height: 150px;
}

.type-badge {
    background: beige
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
}
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokeData App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Explorador Pokémon</h1>
        <div class="search-container">
            <input type="text" id="pokemonInput" placeholder="Nombre del pokémon...">
            <button id="searchBtn">Buscar</button>
        </div>
    </header>

    <main id="app">
        <div id="cardContainer" class="card">
            <p>Busca un pokémon para ver sus estadísticas.</p>
        </div>
    </main>


<script>
   
const boton = document.getElementById('searchBtn');
const input = document.getElementById('pokemonInput');
const contenedor = document.getElementById('cardContainer');

// 2. Definimos qué pasa cuando hacemos clic
boton.onclick = function() {
    const nombre = input.value.toLowerCase();
    const url = 'https://pokeapi.co/api/v2/pokemon/' + nombre;
    

    // 3. Conectamos con internet (Fetch)
    fetch(url)
        .then(respuesta => respuesta.json()) // Convertimos la respuesta a un objeto que JS entienda
        .then(datos => {
            const nombresTipos = datos.types.map(t => t.type.name).join(', ');
            // 4. Mostramos los datos en el HTML
            contenedor.innerHTML = `
                <h2>${datos.name}</h2>
                <img src="${datos.sprites.front_default}">
                <p>Tipo: ${nombresTipos} </p>
                <p>Peso: ${datos.weight/10} kg</p>
                <p>Altura: ${datos.height/10} metros </p>
            `;
        })
        .catch(error => {
            contenedor.innerHTML = "Error: No se encontró el Pokémon";
        });
};

</script>
</body>
</html>