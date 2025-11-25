
const btnTacos = document.getElementById('btnTacos');
const btnBebidas = document.getElementById('btnBebidas');
const btnMas = document.getElementById('btnMas');
const btnPagar = document.getElementById('btnPagar');
const btnCancelar = document.getElementById('btnCancelar');

const btnLogin = document.getElementById('btnLogin');



const btnPendientes = document.getElementById('btnPendientes');
const btnReporte = document.getElementById('btnReporte');

const contenidoMenu = document.getElementById('contenidoMenu');
const contenidoOrden = document.getElementById('contenido_orden');



//Ventana login
document.addEventListener("DOMContentLoaded", () => {

    const btnLogin = document.getElementById("btnLogin");
    if (btnLogin) {
        btnLogin.addEventListener("click", () => {
            window.location.href = "login.php";
        });
    }

});

let total = 0;
let ordenItems = [];

function fmt(n) { return Number(n).toFixed(2); }

function mostrarContenido(titulo, htmlContenido) {
    contenidoMenu.innerHTML = `
        <h2>${titulo}</h2>
        <div class="contenido-items">${htmlContenido}</div>
    `;
}

function agregarAOrden(obj) {
    let found = ordenItems.find(i => i.id_producto == obj.id_producto);
    if (found) found.cantidad += 1;
    else ordenItems.push({ ...obj, cantidad: 1 });

    total += parseFloat(obj.precio_unit);
    renderOrden();
}

function renderOrden() {
    contenidoOrden.innerHTML = '<h2>Orden</h2>';
    const list = document.createElement('div');

    ordenItems.forEach(i => {
        const row = document.createElement('div');
        row.className = 'item-orden';
        row.innerHTML = `${i.cantidad} × ${i.nombre} — $${fmt(i.precio_unit)} c/u → $${fmt(i.cantidad * i.precio_unit)}`;

        const btn = document.createElement('button');
        btn.textContent = '−';
        btn.onclick = () => {
            i.cantidad--;
            total -= i.precio_unit;
            if (i.cantidad <= 0) ordenItems = ordenItems.filter(x => x !== i);
            renderOrden();
        };

        row.appendChild(btn);
        list.appendChild(row);
    });

    contenidoOrden.appendChild(list);

    let totalDiv = document.getElementById('total');
    totalDiv.innerHTML = `<strong>Total: $${fmt(total)}</strong>`;
}


// CARGAR PRODUCTOS

async function loadProducts(categoryId, title) {
    try {
        const res = await fetch(`api/get_products.php?category=${categoryId}`);
        const data = await res.json();

        if (!data.ok) return mostrarContenido(title, "<p>Error al cargar productos</p>");

        const html = data.productos.map(p => `
            <div class="producto-card"
                data-id="${p.id_producto}"
                data-nombre="${p.nombre}"
                data-precio="${p.precio}">
                
                <button class="producto-btn">
                    <img src="${p.imagen_path || 'assets/placeholder.png'}" class="img_bebida"/>
                </button>

                <div>${p.nombre}</div>
                <div>$${fmt(p.precio)}</div>
            </div>
        `).join("");

        mostrarContenido(title, html);

    } catch (err) {
        mostrarContenido(title, `<p>${err.message}</p>`);
    }
}


// AGREGAR PRODUCTOS AL HACER CLICK

contenidoMenu.addEventListener("click", e => {
    const card = e.target.closest(".producto-card");
    if (!card) return;

    agregarAOrden({
        id_producto: +card.dataset.id,
        nombre: card.dataset.nombre,
        precio_unit: +card.dataset.precio
    });
});

// PAGAR → CREA ORDEN

btnPagar.addEventListener("click", async () => {
    if (ordenItems.length === 0) return alert("No hay productos.");

    const payload = {
        id_usuario: null,
        items: ordenItems.map(i => ({
            id_producto: +i.id_producto,
            cantidad: +i.cantidad,
            precio_unit: +i.precio_unit
        })),
        total: total
    };

    const res = await fetch("api/create_order.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
    });

    const data = await res.json();

    if (!data.ok) return alert("Error creando orden");

    window.location = `pagar.php?id_orden=${data.id_orden}`;
});


// CANCELAR ORDEN 

btnCancelar.addEventListener("click", () => {
    ordenItems = [];
    total = 0;
    renderOrden();
});


// CUENTAS PENDIENTES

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
                <button class="btnPagarPend" data-id="${p.id_orden}">Pagar</button>
                <button class="btnFin" data-id="${p.id_orden}">Finalizar</button>
                <button class="btnCancel" data-id="${p.id_orden}">Cancelar</button>
            </td>
        `;

        tbody.appendChild(tr);
    });

    activarBotonesPendientes();
}

function activarBotonesPendientes() {
    document.querySelectorAll(".btnPagarPend").forEach(btn => {
        btn.onclick = () => window.location = `pagar.php?id_orden=${btn.dataset.id}`;
    });

    document.querySelectorAll(".btnFin").forEach(btn => {
        btn.onclick = async () => {
            await fetch("api/finalizar_orden.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id_orden: +btn.dataset.id })
            });
            cargarPendientes();
            cargarReporte();
        };
    });

    document.querySelectorAll(".btnCancel").forEach(btn => {
        btn.onclick = async () => {
            await fetch("api/cancelar_orden.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id_orden: +btn.dataset.id })
            });
            cargarPendientes();
        };
    });
}


// REPORTE DEL DÍA

async function cargarReporte() {
    const res = await fetch("api/reporte_diario.php");
    const data = await res.json();

    document.getElementById("totalDia").textContent =
        `Total del día: $${data.totalDia || 0}`;

    const tbody = document.querySelector("#tablaReporte tbody");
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



// PANEL DESPLEGABLES

const btnPanelPendientes = document.getElementById("btnPendientes");
const btnPanelReporte   = document.getElementById("btnReporte");

const panelPendientes = document.getElementById("panelPendientes");
const panelReporte   = document.getElementById("panelReporte");

// Cerrar paneles
document.getElementById("cerrarPendientes").onclick = () => {
    panelPendientes.classList.remove("abierto");
};
document.getElementById("cerrarReporte").onclick = () => {
    panelReporte.classList.remove("abierto");
};

// Abrir panel de PENDIENTES
btnPanelPendientes.onclick = () => {
    cargarPendientes();
    panelReporte.classList.remove("abierto");
    panelPendientes.classList.add("abierto");
};

// Abrir panel de REPORTE
btnPanelReporte.onclick = () => {
    cargarReporte();
    panelPendientes.classList.remove("abierto");
    panelReporte.classList.add("abierto");
};

const btnGuardarPendiente = document.getElementById('btnGuardarPendiente');

btnGuardarPendiente.onclick = async () => {
    if (ordenItems.length === 0) return alert("No hay productos.");

    const payload = {
        id_usuario: null,
        items: ordenItems.map(i => ({
            id_producto: +i.id_producto,
            cantidad: +i.cantidad,
            precio_unit: +i.precio_unit
        })),
        total: total
    };

    const res = await fetch("api/create_order.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
    });

    const data = await res.json();

    if (!data.ok) return alert("Error al guardar pendiente");

    alert("Orden enviada a pendientes");

    ordenItems = [];
    total = 0;
    renderOrden();
};




btnTacos.onclick = () => {
    loadProducts(1, "Tacos Disponibles");
};

btnBebidas.onclick = () => {
    loadProducts(2, "Bebidas");
};

btnMas.onclick = () => {
    loadProducts(3, "Complementos");
};


loadProducts(1, "Tacos Disponibles");
