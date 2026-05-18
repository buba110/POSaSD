<?php
require_once '../config/db.php';
require_once '../vendor/autoload.php';  // Asegúrate de tener DOMPDF instalado

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

$id = (int)$_GET['id'];
$cot = $conexion->query("SELECT c.*, cl.nombre as cliente_nombre, cl.direccion, cl.telefono, cl.rfc 
                         FROM cotizaciones c 
                         LEFT JOIN clientes cl ON c.cliente_id=cl.id 
                         WHERE c.id=$id")->fetch_assoc();
if(!$cot) die("Cotización no encontrada");

$detalles = $conexion->query("SELECT * FROM cotizacion_detalle WHERE cotizacion_id=$id");

// Construir HTML para PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cotización #'.$cot['folio'].'</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .empresa { font-size: 24px; font-weight: bold; color: #2563EB; }
        .folio { font-size: 18px; background: #f0f0f0; padding: 5px; }
        .cliente-info { margin: 20px 0; padding: 10px; border: 1px solid #ccc; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #0F172A; color: white; }
        .totales { text-align: right; margin-top: 20px; }
        .footer { margin-top: 40px; font-size: 12px; text-align: center; border-top: 1px solid #ccc; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="empresa">Mi Empresa S.A. de C.V.</div>
        <div>RFC: MIE131231XXX | Tel: 555-123456</div>
        <div class="folio">COTIZACIÓN #'.$cot['folio'].'</div>
        <div>Fecha: '.$cot['fecha'].' | Vigencia: '.$cot['vigencia_dias'].' días</div>
    </div>

    <div class="cliente-info">
        <strong>Cliente:</strong> '.htmlspecialchars($cot['cliente_nombre']).'<br>
        <strong>Dirección:</strong> '.nl2br(htmlspecialchars($cot['direccion'])).'<br>
        <strong>Teléfono:</strong> '.$cot['telefono'].' | <strong>RFC:</strong> '.$cot['rfc'].'
    </div>

    <table>
        <thead>
            <tr><th>Cantidad</th><th>Descripción</th><th>Precio</th><th>Subtotal</th><th>IVA</th><th>Total</th></tr>
        </thead>
        <tbody>';
while($d = $detalles->fetch_assoc()) {
    $html .= '<tr>
        <td>'.$d['cantidad'].'</td>
        <td>'.htmlspecialchars($d['producto']).'</td>
        <td>$'.number_format($d['precio'],2).'</td>
        <td>$'.number_format($d['subtotal'],2).'</td>
        <td>'.$d['iva'].'%</td>
        <td>$'.number_format($d['total'],2).'</td>
    </tr>';
}
$html .= '
        </tbody>
    </table>

    <div class="totales">
        <strong>Subtotal:</strong> $'.number_format($cot['subtotal'],2).'<br>
        <strong>IVA:</strong> $'.number_format($cot['iva'],2).'<br>
        <strong style="font-size: 18px;">TOTAL: $'.number_format($cot['total'],2).'</strong>
    </div>

    <div class="footer">
        <p>Formas de pago: Transferencia bancaria / Efectivo</p>
        <p>Banco: XYZ | Cuenta: 123456789 | CLABE: 002010077654321234</p>
        <p>Este documento es una cotización válida por '.$cot['vigencia_dias'].' días. Para cualquier aclaración contáctanos.</p>
        <p>____________________<br>Firma autorizada</p>
    </div>
</body>
</html>';

$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("cotizacion_{$cot['folio']}.pdf");
exit;