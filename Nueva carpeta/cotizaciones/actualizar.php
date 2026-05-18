<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT c.*, cl.nombre as cliente_nombre, cl.id as cliente_id FROM cotizaciones c JOIN clientes cl ON c.cliente_id = cl.id WHERE c.id = ? AND c.estado = 'Pendiente'");
$stmt->execute([$id]);
$cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$cotizacion) {
    header("Location: index.php");
    exit;
}
$detalles = $pdo->prepare("SELECT * FROM cotizacion_detalle WHERE cotizacion_id = ?");
$detalles->execute([$id]);
$detalles = $detalles->fetchAll(PDO::FETCH_ASSOC);
$productos_json = json_encode(array_map(function($d) {
    return ['id' => $d['producto_id'], 'nombre' => $d['producto'], 'cantidad' => $d['cantidad'], 'precio' => floatval($d['precio'])];
}, $detalles));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cotización - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
    <style>
        .productos-table { width:100%; border-collapse: collapse; }
        .productos-table th, .productos-table td { padding:0.5rem; border-bottom:1px solid #f0e0da; }
        .cantidad-input { width:70px; padding:0.4rem; text-align:center; }
        .btn-eliminar { background:none; border:none; color:#b34e3a; cursor:pointer; font-size:1.2rem; }
        .sugerencias { background:white; border:1px solid #f0e0da; border-radius:1rem; max-height:200px; overflow-y:auto; position:absolute; z-index:1000; width:calc(100% - 2rem); }
        .sugerencia-item { padding:0.6rem; cursor:pointer; border-bottom:1px solid #f0e0da; }
        .sugerencia-item:hover { background-color:var(--crema-fondo); }
        .relative { position:relative; }
    </style>
</head>
<body>
<div class="container">
    <div class="logo-temp" style="justify-content:space-between;">
        <div><i class="fas fa-cupcake"></i> <span class="logo-texto">Dulces Suspiros</span></div>
        <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
    <div class="card">
        <h2>Editar Cotización <?= htmlspecialchars($cotizacion['folio']) ?></h2>
        <form id="editForm" method="POST" action="actualizar.php">
            <input type="hidden" name="cotizacion_id" value="<?= $id ?>">
            
            <label>Cliente</label>
            <div class="relative">
                <input type="text" id="clienteBuscar" value="<?= htmlspecialchars($cotizacion['cliente_nombre']) ?>" autocomplete="off">
                <input type="hidden" name="cliente_id" id="cliente_id" value="<?= $cotizacion['cliente_id'] ?>">
                <div id="clienteSugerencias" class="sugerencias" style="display:none;"></div>
            </div>
            
            <label>IVA Global (%)</label>
            <input type="number" step="any" name="iva_global" id="iva_global" value="<?= $cotizacion['iva_global'] ?>">
            
            <label>Tipo de cambio (USD/MXN)</label>
            <input type="number" step="any" name="tipo_cambio" id="tipo_cambio" value="<?= $cotizacion['tipo_cambio'] ?>">
            
            <label>Observaciones</label>
            <textarea name="observaciones" rows="2"><?= htmlspecialchars($cotizacion['observaciones']) ?></textarea>
            
            <h3>Productos</h3>
            <div class="relative">
                <input type="text" id="productoBuscar" placeholder="Agregar producto...">
                <div id="productoSugerencias" class="sugerencias" style="display:none;"></div>
            </div>
            <table class="productos-table" id="productosTabla">
                <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><th></th></tr></thead>
                <tbody id="productosBody"></tbody>
            </table>
            <div style="text-align:right; margin-top:1rem;">
                <p><strong>Subtotal:</strong> $<span id="subtotal">0.00</span></p>
                <p><strong>IVA (</strong><span id="iva_porcentaje_mostrar"><?= $cotizacion['iva_global'] ?></span>%<strong>):</strong> $<span id="iva_monto">0.00</span></p>
                <p><strong>Total:</strong> $<span id="total">0.00</span></p>
            </div>
            <div style="display:flex; gap:1rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="ver.php?id=<?= $id ?>" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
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
let productosAgregados = <?= $productos_json ?>;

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
        inputCant.type = 'number'; inputCant.step = '1'; inputCant.value = p.cantidad;
        inputCant.classList.add('cantidad-input');
        inputCant.addEventListener('change', (e) => { p.cantidad = parseFloat(e.target.value) || 0; renderizarTabla(); });
        cellCant.appendChild(inputCant);
        row.insertCell(2).innerText = `$${p.precio.toFixed(2)}`;
        row.insertCell(3).innerText = `$${subtotalItem.toFixed(2)}`;
        const cellDel = row.insertCell(4);
        const btnDel = document.createElement('button');
        btnDel.innerHTML = '<i class="fas fa-trash-alt"></i>';
        btnDel.classList.add('btn-eliminar');
        btnDel.onclick = () => { productosAgregados.splice(idx,1); renderizarTabla(); };
        cellDel.appendChild(btnDel);
    });
    // Campo oculto para enviar productos
    let hidden = document.querySelector('input[name="productos_json"]');
    if(!hidden) { hidden = document.createElement('input'); hidden.type='hidden'; hidden.name='productos_json'; document.getElementById('editForm').appendChild(hidden); }
    hidden.value = JSON.stringify(productosAgregados);
    
    const ivaPorcentaje = parseFloat(document.getElementById('iva_global').value) || 0;
    const ivaMonto = subtotal * (ivaPorcentaje / 100);
    const total = subtotal + ivaMonto;
    document.getElementById('subtotal').innerText = subtotal.toFixed(2);
    document.getElementById('iva_monto').innerText = ivaMonto.toFixed(2);
    document.getElementById('total').innerText = total.toFixed(2);
    document.getElementById('iva_porcentaje_mostrar').innerText = ivaPorcentaje;
}

document.getElementById('iva_global').addEventListener('input', () => renderizarTabla());

// Búsqueda cliente
const clienteInput = document.getElementById('clienteBuscar');
const clienteId = document.getElementById('cliente_id');
const clienteSugerencias = document.getElementById('clienteSugerencias');
clienteInput.addEventListener('input', function() {
    let term = this.value.trim();
    if(term.length<2) { clienteSugerencias.style.display='none'; return; }
    fetch(`../buscar_clientes.php?term=${encodeURIComponent(term)}`)
        .then(res=>res.json())
        .then(data=>{
            if(data.length){
                clienteSugerencias.innerHTML = data.map(c=>`<div class="sugerencia-item" data-id="${c.id}" data-nombre="${c.nombre}">${c.nombre} - ${c.email||''}</div>`).join('');
                clienteSugerencias.style.display='block';
                document.querySelectorAll('#clienteSugerencias .sugerencia-item').forEach(el=>{
                    el.addEventListener('click',()=>{
                        clienteInput.value = el.dataset.nombre;
                        clienteId.value = el.dataset.id;
                        clienteSugerencias.style.display='none';
                    });
                });
            } else { clienteSugerencias.style.display='none'; }
        });
});

// Búsqueda producto
const productoInput = document.getElementById('productoBuscar');
const productoSugerencias = document.getElementById('productoSugerencias');
productoInput.addEventListener('input', function() {
    let term = this.value.trim();
    if(term.length<2) { productoSugerencias.style.display='none'; return; }
    fetch(`../buscar_productos.php?term=${encodeURIComponent(term)}`)
        .then(res=>res.json())
        .then(data=>{
            if(data.length){
                productoSugerencias.innerHTML = data.map(p=>`<div class="sugerencia-item" data-id="${p.id}" data-nombre="${p.nombre}" data-precio="${p.precio_venta}">${p.nombre} - $${parseFloat(p.precio_venta).toFixed(2)}</div>`).join('');
                productoSugerencias.style.display='block';
                document.querySelectorAll('#productoSugerencias .sugerencia-item').forEach(el=>{
                    el.addEventListener('click',()=>{
                        const id = el.dataset.id, nombre = el.dataset.nombre, precio = parseFloat(el.dataset.precio);
                        productosAgregados.push({id, nombre, cantidad:1, precio});
                        renderizarTabla();
                        productoInput.value = '';
                        productoSugerencias.style.display='none';
                    });
                });
            } else { productoSugerencias.style.display='none'; }
        });
});
renderizarTabla();
</script>
</body>
</html>