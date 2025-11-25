// TOMAR TOTAL
const totalElemento = document.querySelector('#total strong');
let totalAPagar = parseFloat(totalElemento.textContent.replace(/[^0-9.]/g, "")) || 0;

// BOTONES DE BILLETES
const btnVeinte = document.getElementById('btnVeinte');
const btnCincuenta = document.getElementById('btnCincuenta');
const btnCien = document.getElementById('btnCien');
const btnDocientos = document.getElementById('btnDocientos');
const btnQuinientos = document.getElementById('btnQuinientos');
const btnMil = document.getElementById('btnMil');

const pagado = document.querySelector('#pagado strong');
let totalPagado = 0;

// Función para actualizar el total pagado en pantalla
function actualizarPagado() {
    pagado.textContent = `Total seleccionado: $${totalPagado.toFixed(2)}`;
}

// Agregar pago
function agregarPago(valor) {
    totalPagado += valor;
    actualizarPagado();
}

// Eventos botones billetes
btnVeinte.addEventListener('click', () => agregarPago(20));
btnCincuenta.addEventListener('click', () => agregarPago(50));
btnCien.addEventListener('click', () => agregarPago(100));
btnDocientos.addEventListener('click', () => agregarPago(200));
btnQuinientos.addEventListener('click', () => agregarPago(500));
if (btnMil) btnMil.addEventListener('click', () => agregarPago(1000));

// ELIMINAR PAGO
document.getElementById('elim').addEventListener('click', () => {
    totalPagado = 0;
    actualizarPagado();
});

// MODAL TECLADO
const abrirTeclado = document.getElementById("abrirTeclado");
const modal = document.getElementById("tecladoModal");
const cerrarTeclado = document.getElementById("cerrarTeclado");

abrirTeclado.addEventListener("click", () => modal.style.display = "flex");
cerrarTeclado.addEventListener("click", () => modal.style.display = "none");
window.addEventListener("click", e => { if (e.target === modal) modal.style.display = "none"; });

// TECLADO NUMÉRICO
let montoIngresado = "";
const botones = document.querySelectorAll(".num");
const displayMonto = document.getElementById("displayMonto");
const btnBorrar = document.getElementById("borrar");
const btnOk = document.getElementById("ok");

botones.forEach(btn => {
    btn.addEventListener("click", () => {
        if (montoIngresado.length < 6) {
            montoIngresado += btn.textContent;
            displayMonto.textContent = `$${montoIngresado}`;
        }
    });
});

btnBorrar.addEventListener("click", () => {
    montoIngresado = montoIngresado.slice(0, -1);
    displayMonto.textContent = `$${montoIngresado || 0}`;
});

btnOk.addEventListener("click", () => {
    const monto = parseFloat(montoIngresado);
    if (!isNaN(monto) && monto > 0) {
        totalPagado += monto;
        actualizarPagado();
    }
    montoIngresado = "";
    displayMonto.textContent = "$0";
    modal.style.display = "none";
});

// BOTÓN DE REGRESAR
document.getElementById('back').addEventListener('click', () => window.location.href = "index.php");

// FUNCION MOSTRAR CAMBIO
function mostrarCambio(cambio) {
    return new Promise(resolve => {
        if (cambio <= 0) return resolve(); // no mostrar si no hay cambio
        const ventana = document.getElementById('ventanaCambio');
        const monto = document.getElementById('montoCambio');
        const cerrar = document.getElementById('cerrarCambio');
        const ok = document.getElementById('okCambio');

        monto.textContent = `$${cambio.toFixed(2)}`;
        ventana.style.display = 'flex';

        const cerrarVentana = () => {
            ventana.style.display = 'none';
            cerrar.onclick = null;
            ok.onclick = null;
            window.onclick = null;
            resolve();
        };

        cerrar.onclick = cerrarVentana;
        ok.onclick = cerrarVentana;
        window.onclick = e => { if (e.target === ventana) cerrarVentana(); };
    });
}

// TERMINAR / CALCULAR CAMBIO
document.getElementById('terminar').addEventListener('click', async () => {
    if (totalPagado < totalAPagar) {
        alert("Pago insuficiente.");
        return;
    }

    const cambio = totalPagado - totalAPagar;
    const idOrden = new URLSearchParams(window.location.search).get("id_orden");

    // Guardar pago en la base de datos
    try {
        await fetch("api/pagar_orden.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id_orden: idOrden })
        });
    } catch (error) {
        console.error("Error al guardar pago:", error);
        alert("Ocurrió un error al procesar el pago.");
        return;
    }

    // Mostrar ventana de cambio solo si aplica
    if (cambio > 0) {
        await mostrarCambio(cambio);
    }

    alert("Pago completado.");
    sessionStorage.removeItem('categoriaSeleccionada');
    sessionStorage.removeItem('totalAPagar');
    window.location.href = "index.php";
});

// Inicializar total pagado en pantalla
actualizarPagado();
