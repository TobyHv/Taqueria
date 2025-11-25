async function cargarPendientes() {
    const res = await fetch("api/get_pendientes.php");
    const data = await res.json();

    const tbody = document.querySelector("#tablaPendientes tbody");
    tbody.innerHTML = "";

    data.pendientes.forEach(p => {
        const tr = document.createElement("tr");

        tr.innerHTML = `
            <td>${p.id_orden}</td>
            <td>$${p.total}</td>
            <td>${p.fecha}</td>
            <td>
                <button onclick="finalizar(${p.id_orden})">modificar</button>
                <button onclick="cancelar(${p.id_orden})">Cancelar</button>
                <button onclick="pagar(${p.id_orden})">Pagar</button>
            </td>
        `;

        tbody.appendChild(tr);
    });
}

async function cancelar(id) {
    if (!confirm("¿Seguro que deseas CANCELAR esta orden?")) return;

    await fetch("api/cancelar_orden.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id_orden: id })
    });

    cargarPendientes();
}

async function finalizar(id) {
    if (!confirm("¿Marcar como PAGADA esta orden?")) return;

    await fetch("api/finalizar_orden.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id_orden: id })
    });

    cargarPendientes();
}

function pagar(id) {
    window.location = `pagar.php?id_orden=${id}`;
}

cargarPendientes();
