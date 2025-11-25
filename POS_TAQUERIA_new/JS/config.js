const btnInicio = document.getElementById('btnInicio');

document.addEventListener("DOMContentLoaded", () => {


     document.getElementById("btnInicio").addEventListener("click", () => {
        window.location.href = "index.php";
    });

});

document.addEventListener("DOMContentLoaded", () => {
    fetch("api/get_usuario.php")
        .then(res => res.json())
        .then(data => {
            if(data.ok && data.usuario){
                document.getElementById("nombre").value = data.usuario.nombre;
                document.getElementById("id").value = data.usuario.id_usuario;
            } else {
                console.log("No se encontraron datos del usuario");
            }
        })
        .catch(err => console.error("Error al obtener datos:", err));
});
