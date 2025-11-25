async function cargarReporte() {
    const res = await fetch("api/reporte_diario.php");
    const data = await res.json();

    document.getElementById("total").innerHTML =
        "<h2>Total del día: $" + (data.totalDia || 0) + "</h2>";

    const tbody = document.querySelector("#tablaVentas tbody");
    tbody.innerHTML = "";

    data.ventas.forEach(v => {
        const tr = document.createElement("tr");

        tr.innerHTML = `
            <td>${v.id_orden}</td>
            <td>$${v.total}</td>
            <td>${v.fecha}</td>
        `;

        tbody.appendChild(tr);
    });
}

cargarReporte();

