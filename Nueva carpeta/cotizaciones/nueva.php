<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

// Recuperar datos de recotización si existen
$recotizar_data = $_SESSION['recotizar_data'] ?? null;
if ($recotizar_data) {
    unset($_SESSION['recotizar_data']);
}

// Obtener lista de productos para el autocompletado (JSON)
$productos = $pdo->query("SELECT id, nombre, precio_venta FROM productos ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Nueva Cotización - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
    <style>
        /* Estilos adicionales para la tabla de productos */
        .productos-table {
            width: 100%;
            border-collapse: collapse;
        }
        .productos-table th, .productos-table td {
            padding: 0.5rem;
            border-bottom: 1px solid #f0e0da;
            vertical-align: middle;
        }
        .cantidad-input {
            width: 70px;
            padding: 0.4rem;
            text-align: center;
        }
        .btn-eliminar {
            background: none;
            border: none;
            color: #b34e3a;
            cursor: pointer;
            font-size: 1.2rem;
        }
        .sugerencias {
            background: white;
            border: 1px solid #f0e0da;
            border-radius: 1rem;
            max-height: 200px;
            overflow-y: auto;
            position: absolute;
            z-index: 1000;
            width: calc(100% - 2rem);
            box-shadow: var(--sombra);
        }
        .sugerencia-item {
            padding: 0.6rem;
            cursor: pointer;
            border-bottom: 1px solid #f0e0da;
        }
        .sugerencia-item:hover {
            background-color: var(--crema-fondo);
        }
        .relative {
            position: relative;
        }
    </style>
</head>
<body>

<div class="container" style="padding-top: 0.8rem;">
    <div class="logo-temp" style="justify-content: space-between;">
        <div style="display: flex; align-items: center; gap:0.5rem;">
            <i class="fas fa-cupcake"></i>
            <div><span class="logo-texto">Dulces Suspiros</span><small>Nueva Cotización</small></div>
        </div>
        <a href="index.php" class="btn btn-outline" style="padding:0.3rem 0.8rem;"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>

    <form id="cotizacionForm" method="POST" action="guardar.php">
        <!-- Datos de cliente -->
        <div class="card" style="margin-top: 1rem;">
            <h3><i class="fas fa-user"></i> Cliente</h3>
            <div class="relative" style="position: relative;">
                <input type="text" id="clienteBuscar" placeholder="Buscar cliente..." autocomplete="off" value="<?= htmlspecialchars($recotizar_data['cliente_nombre'] ?? '') ?>">
                <input type="hidden" name="cliente_id" id="cliente_id" value="<?= $recotizar_data['cliente_id'] ?? '' ?>">
                <div id="clienteSugerencias" class="sugerencias" style="display:none;"></div>
            </div>
            <button type="button" class="btn btn-outline" style="margin-top: 0.5rem;" onclick="abrirModalCliente()"><i class="fas fa-plus"></i> Nuevo cliente</button>
        </div>

        <!-- Datos generales -->
        <div class="card">
            <h3><i class="fas fa-cog"></i> Configuración</h3>
            <label>IVA Global (%)</label>
            <input type="number" step="any" name="iva_global" id="iva_global" value="<?= $recotizar_data['iva_global'] ?? 16 ?>" required>
            <label>Tipo de cambio (USD/MXN)</label>
            <input type="number" step="any" name="tipo_cambio" id="tipo_cambio" value="<?= $recotizar_data['tipo_cambio'] ?? 20.00 ?>" required>
            <label>Observaciones</label>
            <textarea name="observaciones" rows="2"><?= htmlspecialchars($recotizar_data['observaciones'] ?? '') ?></textarea>
        </div>

        <!-- Productos -->
        <div class="card">
            <h3><i class="fas fa-cake"></i> Productos</h3>
            <div class="relative">
                <input type="text" id="productoBuscar" placeholder="Buscar producto..." autocomplete="off">
                <div id="productoSugerencias" class="sugerencias" style="display:none;"></div>
            </div>
            <button type="button" class="btn btn-outline" style="margin-top: 0.5rem;" onclick="abrirModalProducto()"><i class="fas fa-plus"></i> Nuevo producto</button>

            <table class="productos-table" id="productosTabla">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="productosBody">
                    <!-- Los productos se cargarán aquí desde JavaScript (recotización o vacío) -->
                </tbody>
            </table>

            <div style="text-align: right; margin-top: 1rem;">
                <p><strong>Subtotal:</strong> $<span id="subtotal">0.00</span></p>
                <p><strong>IVA (</strong><span id="iva_porcentaje_mostrar">16</span>%<strong>):</strong> $<span id="iva_monto">0.00</span></p>
                <p><strong>Total:</strong> $<span id="total">0.00</span></p>
            </div>
        </div>

        <div style="display: flex; gap:1rem; margin: 1rem 0;">
            <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fas fa-save"></i> Guardar Cotización</button>
            <button type="button" class="btn btn-outline" onclick="window.location.href='index.php'">Cancelar</button>
        </div>
    </form>
</div>

<!-- Modal para crear cliente -->
<div id="modalCliente" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; align-items:center; justify-content:center;">
    <div class="card" style="width:90%; max-width:400px; margin:auto;">
        <h3>Nuevo Cliente</h3>
        <input type="text" id="nuevoClienteNombre" placeholder="Nombre *">
        <input type="email" id="nuevoClienteEmail" placeholder="Email">
        <input type="text" id="nuevoClienteTelefono" placeholder="Teléfono">
        <textarea id="nuevoClienteDireccion" placeholder="Dirección"></textarea>
        <div style="display:flex; gap:1rem;">
            <button class="btn btn-primary" onclick="crearCliente()">Guardar</button>
            <button class="btn btn-outline" onclick="cerrarModal('modalCliente')">Cancelar</button>
        </div>
    </div>
</div>

<!-- Modal para crear producto -->
<div id="modalProducto" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; align-items:center; justify-content:center;">
    <div class="card" style="width:90%; max-width:400px; margin:auto;">
        <h3>Nuevo Producto</h3>
        <input type="text" id="nuevoProductoNombre" placeholder="Nombre *">
        <textarea id="nuevoProductoDescripcion" placeholder="Descripción"></textarea>
        <input type="number" step="0.01" id="nuevoProductoPrecio" placeholder="Precio *">
        <div style="display:flex; gap:1rem;">
            <button class="btn btn-primary" onclick="crearProducto()">Guardar</button>
            <button class="btn btn-outline" onclick="cerrarModal('modalProducto')">Cancelar</button>
        </div>
    </div>
</div>

<div class="bottom-nav">
    <a href="../dashboard.php"><i class="fas fa-chart-line"></i><span>Inicio</span></a>
    <a href="../clientes/"><i class="fas fa-users"></i><span>Clientes</span></a>
    <a href="../productos/"><i class="fas fa-cake"></i><span>Productos</span></a>
    <a href="index.php" class="active"><i class="fas fa-file-invoice"></i><span>Cotis</span></a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</div>

<script>
// Variables globales
let productosAgregados = [];

<?php if ($recotizar_data && isset($recotizar_data['items'])): ?>
// Precargar productos de recotización
productosAgregados = <?= json_encode($recotizar_data['items']) ?>;
<?php endif; ?>

// Búsqueda de clientes
const clienteInput = document.getElementById('clienteBuscar');
const clienteIdInput = document.getElementById('cliente_id');
const clienteSugerencias = document.getElementById('clienteSugerencias');

clienteInput.addEventListener('input', function() {
    const term = this.value.trim();
    if (term.length < 2) {
        clienteSugerencias.style.display = 'none';
        return;
    }
    fetch(`../buscar_clientes.php?term=${encodeURIComponent(term)}`)
        .then(res => res.json())
        .then(data => {
            if (data.length) {
                clienteSugerencias.innerHTML = data.map(c => `<div class="sugerencia-item" data-id="${c.id}" data-nombre="${c.nombre}">${c.nombre} - ${c.email || ''}</div>`).join('');
                clienteSugerencias.style.display = 'block';
                document.querySelectorAll('.sugerencia-item').forEach(el => {
                    el.addEventListener('click', () => {
                        clienteInput.value = el.dataset.nombre;
                        clienteIdInput.value = el.dataset.id;
                        clienteSugerencias.style.display = 'none';
                    });
                });
            } else {
                clienteSugerencias.style.display = 'none';
            }
        });
});

// Búsqueda de productos
const productoInput = document.getElementById('productoBuscar');
const productoSugerencias = document.getElementById('productoSugerencias');

productoInput.addEventListener('input', function() {
    const term = this.value.trim();
    if (term.length < 2) {
        productoSugerencias.style.display = 'none';
        return;
    }
    fetch(`../buscar_productos.php?term=${encodeURIComponent(term)}`)
        .then(res => res.json())
        .then(data => {
            if (data.length) {
                productoSugerencias.innerHTML = data.map(p => `<div class="sugerencia-item" data-id="${p.id}" data-nombre="${p.nombre}" data-precio="${p.precio_venta}">${p.nombre} - $${parseFloat(p.precio_venta).toFixed(2)}</div>`).join('');
                productoSugerencias.style.display = 'block';
                document.querySelectorAll('.sugerencia-item').forEach(el => {
                    el.addEventListener('click', () => {
                        const id = el.dataset.id;
                        const nombre = el.dataset.nombre;
                        const precio = parseFloat(el.dataset.precio);
                        agregarProducto(id, nombre, precio);
                        productoInput.value = '';
                        productoSugerencias.style.display = 'none';
                    });
                });
            } else {
                productoSugerencias.style.display = 'none';
            }
        });
});

function agregarProducto(id, nombre, precio, cantidad = 1) {
    const existente = productosAgregados.find(p => p.id == id);
    if (existente) {
        existente.cantidad += cantidad;
    } else {
        productosAgregados.push({ id, nombre, precio, cantidad });
    }
    renderizarTabla();
}

function eliminarProducto(index) {
    productosAgregados.splice(index, 1);
    renderizarTabla();
}

function renderizarTabla() {
    const tbody = document.getElementById('productosBody');
    tbody.innerHTML = '';
    let subtotal = 0;
    productosAgregados.forEach((p, idx) => {
        const subtotalItem = p.precio * p.cantidad;
        subtotal += subtotalItem;
        const row = tbody.insertRow();
        row.insertCell(0).innerText = p.nombre;
        const cellCant = row.insertCell(1);
        const inputCant = document.createElement('input');
        inputCant.type = 'number';
        inputCant.step = '1';
        inputCant.value = p.cantidad;
        inputCant.classList.add('cantidad-input');
        inputCant.addEventListener('change', (e) => {
            p.cantidad = parseFloat(e.target.value) || 0;
            renderizarTabla();
        });
        cellCant.appendChild(inputCant);
        row.insertCell(2).innerText = `$${p.precio.toFixed(2)}`;
        row.insertCell(3).innerText = `$${subtotalItem.toFixed(2)}`;
        const cellDel = row.insertCell(4);
        const btnDel = document.createElement('button');
        btnDel.innerHTML = '<i class="fas fa-trash-alt"></i>';
        btnDel.classList.add('btn-eliminar');
        btnDel.onclick = () => eliminarProducto(idx);
        cellDel.appendChild(btnDel);
    });
    // Campos ocultos para enviar productos en el formulario
    const hiddenInputs = document.querySelectorAll('input[name="productos_json"]');
    hiddenInputs.forEach(h => h.remove());
    const inputJson = document.createElement('input');
    inputJson.type = 'hidden';
    inputJson.name = 'productos_json';
    inputJson.value = JSON.stringify(productosAgregados.map(p => ({ id: p.id, cantidad: p.cantidad, precio: p.precio, nombre: p.nombre })));
    document.getElementById('cotizacionForm').appendChild(inputJson);

    // Recalcular totales
    const ivaPorcentaje = parseFloat(document.getElementById('iva_global').value) || 0;
    const ivaMonto = subtotal * (ivaPorcentaje / 100);
    const total = subtotal + ivaMonto;
    document.getElementById('subtotal').innerText = subtotal.toFixed(2);
    document.getElementById('iva_monto').innerText = ivaMonto.toFixed(2);
    document.getElementById('total').innerText = total.toFixed(2);
    document.getElementById('iva_porcentaje_mostrar').innerText = ivaPorcentaje;
}

// Actualizar totales cuando cambie IVA global
document.getElementById('iva_global').addEventListener('input', () => renderizarTabla());
document.getElementById('tipo_cambio').addEventListener('input', () => {});
// Observaciones no afecta cálculos

// Modal cliente
function abrirModalCliente() {
    document.getElementById('modalCliente').style.display = 'flex';
}
function cerrarModal(id) {
    document.getElementById(id).style.display = 'none';
}
function crearCliente() {
    const nombre = document.getElementById('nuevoClienteNombre').value;
    const email = document.getElementById('nuevoClienteEmail').value;
    const telefono = document.getElementById('nuevoClienteTelefono').value;
    const direccion = document.getElementById('nuevoClienteDireccion').value;
    fetch('../crear_cliente_ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `nombre=${encodeURIComponent(nombre)}&email=${encodeURIComponent(email)}&telefono=${encodeURIComponent(telefono)}&direccion=${encodeURIComponent(direccion)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.id) {
            clienteInput.value = data.nombre;
            clienteIdInput.value = data.id;
            cerrarModal('modalCliente');
            // Limpiar modal
            document.getElementById('nuevoClienteNombre').value = '';
            document.getElementById('nuevoClienteEmail').value = '';
            document.getElementById('nuevoClienteTelefono').value = '';
            document.getElementById('nuevoClienteDireccion').value = '';
        } else {
            alert('Error al crear cliente');
        }
    });
}

// Modal producto
function abrirModalProducto() {
    document.getElementById('modalProducto').style.display = 'flex';
}
function crearProducto() {
    const nombre = document.getElementById('nuevoProductoNombre').value;
    const descripcion = document.getElementById('nuevoProductoDescripcion').value;
    const precio = document.getElementById('nuevoProductoPrecio').value;
    fetch('../crear_producto_ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `nombre=${encodeURIComponent(nombre)}&descripcion=${encodeURIComponent(descripcion)}&precio_venta=${encodeURIComponent(precio)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.id) {
            // Agregar producto automáticamente a la tabla
            agregarProducto(data.id, data.nombre, parseFloat(data.precio_venta));
            cerrarModal('modalProducto');
            document.getElementById('nuevoProductoNombre').value = '';
            document.getElementById('nuevoProductoDescripcion').value = '';
            document.getElementById('nuevoProductoPrecio').value = '';
        } else {
            alert('Error al crear producto');
        }
    });
}

// Inicializar tabla si hay productos precargados
if (productosAgregados.length) {
    renderizarTabla();
}
</script>
</body>
</html>