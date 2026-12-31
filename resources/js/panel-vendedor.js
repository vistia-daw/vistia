
//botón variante
let banadirVariante = document.querySelector("#anadirVariante");
//cuerpo de la tabla variantes
let tvariante = document.querySelector("#filasVariantes")

//botón eliminar
let beliminar = document.querySelector("#eliminar");
 
let indice=1;

if (banadirVariante && tvariante) {
    banadirVariante.addEventListener("click", fanadirVariante);
}



//funciones

//para añadir la nueva fila, vamos a copiar la primera y luego vaciarla.
function fanadirVariante() {

    let primeraFila = tvariante.children[0];
    let nuevaFila = primeraFila.cloneNode(true); //clonamos la primera fila
    let campos = nuevaFila.querySelectorAll("input[name], select[name]"); //recuperamos los campos de la fila
    
    for (let i=0; i<campos.length; i++) {
        campos[i].value = "";
        campos[i].name = campos[i].name.replace("[0]","[" + indice + "]");
    }

    let botonEliminar = nuevaFila.querySelector(".eliminar-variante");

        botonEliminar.disabled = false;
        botonEliminar.addEventListener("click", function() {
            nuevaFila.remove();
        });
    tvariante.append(nuevaFila);
    indice++;
}
    
