<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Retiro #<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; margin: 0; padding: 0; color: #000; line-height: 1.2; font-size: 10px; }
        
        /* Header */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .logo-cell { width: 40%; text-align: left; }
        .logo-cell img { height: 70px; }
        .info-cell { width: 60%; text-align: right; vertical-align: top; }
        .doc-title { font-size: 14px; font-weight: 900; margin-bottom: 2px; }
        .order-number { font-size: 16px; font-weight: 900; margin-top: 5px; }
        
        /* Notice Box */
        .notice-section { margin-bottom: 20px; }
        .section-title-main { font-size: 11px; font-weight: 900; margin-bottom: 5px; text-transform: uppercase; }
        .notice-text { font-size: 10px; text-align: justify; color: #333; }

        /* Data Tables */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; table-layout: fixed; }
        .data-table th { background: #f3f4f6; text-align: left; padding: 6px 10px; font-weight: 900; font-size: 10px; border: 1px solid #9ca3af; text-transform: uppercase; }
        .data-table td { border: 1px solid #d1d5db; padding: 6px 10px; vertical-align: top; font-size: 9px; line-height: 1.4; }
        
        .label { font-weight: 700; color: #4b5563; }

        /* Signatures */
        .signature-section { margin-top: 80px; width: 100%; }
        .sig-table { width: 100%; border-collapse: collapse; }
        .sig-box { width: 33.33%; text-align: center; vertical-align: bottom; padding: 0 10px; }
        .sig-line { border-top: 1px solid #000; padding-top: 5px; font-size: 8px; font-weight: 700; }
        .sig-subtext { font-size: 7px; color: #666; margin-top: 10px; }

        /* Footer */
        .footer { position: fixed; bottom: 0; width: 100%; font-size: 8px; color: #666; text-align: center; border-top: 0.5px solid #eee; padding-top: 5px; }
        .page-num { position: absolute; right: 0; bottom: 0; font-size: 9px; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <img src="<?php echo e(asset('images/logo_final.jpg')); ?>" alt="Logo Reparaciones NoA">
            </td>
            <td class="info-cell">
                <div class="doc-title">COMPROBANTE RETIRO DE EQUIPO</div>
                <div style="font-size: 9px; color: #666;">Fecha Impresión: <?php echo e(date('d/m/Y H:i')); ?></div>
                <div class="order-number">Orden N° <?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></div>
                <div style="margin-top: 8px; display: inline-block;">
                    <?php
                        $generator = new \Picqer\Barcode\BarcodeGeneratorHTML();
                        echo $generator->getBarcode(str_pad($order->id, 6, '0', STR_PAD_LEFT), $generator::TYPE_CODE_128, 1.5, 25);
                    ?>
                </div>
            </td>
        </tr>
    </table>

    <div class="notice-section">
        <div class="section-title-main">RETIRO DE EQUIPO</div>
        <div class="notice-text">
            Mediante el presente documento confirmo haber retirado y recibido el equipo que se describe a continuación. Declarando haber leído y estar completamente de acuerdo con la descripción del presente informe de trabajo realizado. Firmando el presente documento en total conformidad.
        </div>
    </div>

    <table class="data-table">
        <tr>
            <th>DATOS DEL CLIENTE</th>
            <th>DATOS DEL EQUIPO</th>
        </tr>
        <tr>
            <td>
                <span class="label">Cliente:</span> <?php echo e((isset($order->client->surname) ? $order->client->surname . ' ' : '') . ($order->client->name ?? 'N/A')); ?><br>
                <span class="label">Teléfono:</span> <?php echo e($order->client->phone ?? 'N/A'); ?><br>
                <span class="label">Correo:</span> <?php echo e($order->client->email ?? 'N/A'); ?>

            </td>
            <td>
                <span class="label">Marca:</span> <?php echo e($order->equipment->brand->name ?? 'N/A'); ?> <span class="label">Modelo:</span> <?php echo e($order->equipment->deviceModel->name ?? 'N/A'); ?><br>
                <span class="label">Serie/IMEI:</span> <?php echo e($order->equipment->serial_number ?? 'N/A'); ?><br>
                <span class="label">Fecha ingreso:</span> <?php echo e($order->created_at->format('d/m/Y H:i')); ?> - <span class="label">Fecha prometida:</span> <?php echo e($order->promised_date ? \Carbon\Carbon::parse($order->promised_date)->format('d/m/Y') : 'N/A'); ?><br>
                <span class="label">Presupuesto:</span> $<?php echo e(number_format($order->budget, 2)); ?> - <span class="label">Adelanto abonado:</span> $<?php echo e(number_format($order->advance ?? 0, 2)); ?>

            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="label">Trabajo:</span> <?php echo e($order->job); ?>

            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="label">Descripción del estado general:</span> <?php echo e($order->general_description ?? 'EQUIPO EN BUENAS CONDICIONES'); ?>

            </td>
        </tr>
    </table>

    <div style="margin-top: 15px; border-bottom: 0.5px solid #ccc; padding-bottom: 5px;">
        <span class="label">(Cliente) Observaciones / Reclamo</span>
    </div>
    <div style="height: 40px;"></div>

    <div style="margin-top: 20px;">
        <div style="font-weight: 900; font-size: 9px; margin-bottom: 3px;">IMPORTANTE:</div>
        <div style="font-size: 8px; text-align: justify; color: #444;">
            De ser retirado por una persona que no sea Sr./Sra. <?php echo e((isset($order->client->surname) ? $order->client->surname . ' ' : '') . ($order->client->name ?? 'N/A')); ?> deberá presentar un comprobante de autorización firmado el cual se adjuntará a este documento.
        </div>
    </div>

    <div class="signature-section">
        <table class="sig-table">
            <tr>
                <td class="sig-box">
                    <div class="sig-line">Firma, <?php echo e((isset($order->client->surname) ? $order->client->surname . ' ' : '') . ($order->client->name ?? 'N/A')); ?></div>
                </td>
                <td class="sig-box">
                    <div class="sig-line">Firma, Empleado responsable</div>
                    <div class="sig-subtext">Aclaración</div>
                </td>
                <td class="sig-box">
                    <div class="sig-line">Firma, Autorizado a retirar</div>
                    <div class="sig-subtext">Aclaración</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Este documento contiene información de propiedad exclusiva de REPARACIONES NOA esta información es personal y no puede ser difundida. Documento generado por la plataforma de gestión Gestioo.com, desarrollada por UniversoCreativo.
        <div class="page-num">1 / 1</div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/service_center/work_orders/print-withdrawal.blade.php ENDPATH**/ ?>