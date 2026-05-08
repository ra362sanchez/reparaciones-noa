<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cotización <?php echo e($quote->quote_number); ?></title>
    <style>
        @page {
            margin: 0.5cm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.4;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .header table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo {
            width: 200px;
        }

        .quote-info {
            text-align: right;
            vertical-align: top;
        }

        .quote-info h1 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }

        .quote-info p {
            margin: 2px 0;
            color: #666;
        }

        .details-container {
            width: 100%;
            margin-bottom: 30px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table td {
            width: 50%;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background: #f8f9fa;
            border-top: 2px solid #333;
            border-bottom: 1px solid #333;
            text-align: left;
            padding: 8px 5px;
            font-weight: bold;
        }

        .items-table td {
            padding: 8px 5px;
            border-bottom: 1px solid #eee;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals-table {
            width: 250px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 5px;
        }

        .total-row {
            font-weight: bold;
            font-size: 12px;
        }

        .terms {
            margin-top: 20px;
            width: 100%;
        }

        .term-item {
            margin-bottom: 5px;
        }

        .term-label {
            font-weight: bold;
        }

        .footer {
            position: absolute;
            bottom: 30px;
            width: 100%;
        }

        .signature-line {
            width: 250px;
            border-top: 1px solid #ddd;
            margin-top: 100px;
            margin-left: auto;
            text-align: center;
            padding-top: 5px;
        }

        .legal-disclaimer {
            font-size: 8px;
            color: #999;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 20px;
        }

        .page-number {
            text-align: right;
            font-size: 9px;
            color: #999;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header">
        <table>
            <tr>
                <td class="logo">
                    <?php if($logoBase64): ?>
                        <img src="<?php echo e($logoBase64); ?>" style="height: 80px;">
                    <?php endif; ?>
                </td>
                <td class="quote-info">
                    <h1>COTIZACIÓN <?php echo e($quote->quote_number); ?></h1>
                    <p>Fecha Impresión: <?php echo e(now()->format('d/m/Y H:i')); ?></p>
                </td>
            </tr>
        </table>
    </div>

    <div class="details-container">
        <table class="details-table">
            <tr>
                <td>
                    <span class="label">R-EPARACIONES NOA</span>
                    <p>Sucursal: SANTA MARIA COLOTEPEC</p>
                </td>
                <td>
                    <span class="label">CLIENTE</span>
                    <p><?php echo e($quote->client->name); ?> (<?php echo e($quote->client->curp ?? 'S/C'); ?>)</p>
                    <?php if($quote->equipment): ?>
                        <p><?php echo e($quote->equipment->brand->name); ?> <?php echo e($quote->equipment->deviceModel->name); ?></p>
                    <?php endif; ?>
                    <p>Teléfono: <?php echo e($quote->client->phone); ?></p>
                    <p>Correo: <?php echo e($quote->client->email); ?></p>
                </td>
            </tr>
        </table>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <?php if($globalConfig['show_product_code'] === 'yes'): ?>
                    <th width="10%">Código</th>
                <?php endif; ?>
                <th width="<?php echo e($globalConfig['show_product_code'] === 'yes' ? '20%' : '30%'); ?>">Concepto</th>
                <th width="20%">Descripción</th>
                <th width="15%">Categoría</th>
                <th width="12%" class="text-right">P.Unitario</th>
                <th width="8%" class="text-center">Cant.</th>
                <th width="15%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $quote->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $section['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <?php if($globalConfig['show_product_code'] === 'yes'): ?>
                            <td><?php echo e($item['code'] ?? $item['id'] ?? '-'); ?></td>
                        <?php endif; ?>
                        <td>
                            <div style="font-weight: bold;"><?php echo e($item['desc']); ?></div>
                        </td>
                        <td style="font-size: 9px; color: #333;">
                            <?php echo e($item['full_desc'] ?? '-'); ?>

                        </td>
                        <td class="text-xs uppercase" style="font-size: 9px;"><?php echo e($item['category'] ?? '-'); ?></td>
                        <td class="text-right">$<?php echo e(number_format($item['price'], 2)); ?></td>
                        <td class="text-center"><?php echo e($item['qty']); ?></td>
                        <td class="text-right">$<?php echo e(number_format($item['price'] * $item['qty'], 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <table class="totals-table">
        <?php if(($globalConfig['discriminate_iva'] ?? 'no') === 'yes'): ?>
            <tr>
                <td class="text-right" style="color: #666;">Subtotal</td>
                <td class="text-right" style="color: #666;">$<?php echo e(number_format($quote->subtotal, 2)); ?></td>
            </tr>
            <tr>
                <td class="text-right" style="color: #666;">IVA (16%)</td>
                <td class="text-right" style="color: #666;">$<?php echo e(number_format($quote->tax, 2)); ?></td>
            </tr>
        <?php endif; ?>
        <tr class="total-row">
            <td class="text-right">Total</td>
            <td class="text-right">$<?php echo e(number_format($quote->total, 2)); ?></td>
        </tr>
    </table>

    <div class="terms">
        <div class="term-item"><span class="term-label">Tiempo de validez:</span> <?php echo e($quote->validity_days); ?> días</div>
        <div class="term-item"><span class="term-label">Tiempo de entrega:</span> <?php echo e($quote->delivery_days); ?> días hábiles</div>
        
        <?php if($quote->payment_method): ?>
            <div class="term-item"><span class="term-label">Forma de pago:</span> <?php echo e($quote->payment_method); ?></div>
        <?php endif; ?>

        <?php if($quote->notes): ?>
            <div class="term-item"><span class="term-label">Notas:</span> <?php echo e($quote->notes); ?></div>
        <?php endif; ?>
    </div>

    <div class="footer">
        <?php if(($globalConfig['request_signature'] ?? 'yes') === 'yes'): ?>
            <div class="signature-line">
                Firma y aclaración
            </div>
        <?php endif; ?>
        <?php if($globalConfig['terms']): ?>
            <div style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 10px; margin-bottom: 20px;">
                <span style="font-weight: bold; font-size: 9px; text-transform: uppercase; color: #666; display: block; margin-bottom: 5px;">Términos y Condiciones:</span>
                <div style="font-size: 8px; color: #777; white-space: pre-wrap; line-height: 1.2;"><?php echo e($globalConfig['terms']); ?></div>
            </div>
        <?php endif; ?>

        <div class="legal-disclaimer">
            Este documento contiene información de propiedad exclusiva de R-EPARACIONES NOA. Esta información es
            personal y no puede ser difundida. Documento generado por R-EPARACIONES NOA.
        </div>
        <div class="page-number">
            1 / 1
        </div>
    </div>
</body>

</html><?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/quotes/pdf.blade.php ENDPATH**/ ?>