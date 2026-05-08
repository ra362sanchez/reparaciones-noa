<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; color: #000; font-size: 11px; }
        .header { display: flex; border: 1px solid #000; margin-bottom: 0; }
        .company-data { flex: 1; padding: 10px; border-right: 1px solid #000; }
        .document-type { width: 50px; height: 50px; border-bottom: 1px solid #000; border-left: 1px solid #000; border-right: 1px solid #000; margin-left: -25px; background: white; text-align: center; font-size: 30px; font-weight: bold; position: absolute; left: 50%; top: 20px; z-index: 10; }
        .invoice-info { flex: 1; padding: 10px; text-align: right; }
        
        .client-section { border-left: 1px solid #000; border-right: 1px solid #000; border-bottom: 1px solid #000; display: flex; }
        .client-data { flex: 1; padding: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #eee; border: 1px solid #000; padding: 5px; text-align: left; }
        td { border-left: 1px solid #000; border-right: 1px solid #000; padding: 5px; }
        .table-row-end td { border-bottom: 1px solid #000; }
        
        .totals-section { display: flex; border-left: 1px solid #000; border-right: 1px solid #000; border-bottom: 1px solid #000; }
        .payment-method { flex: 2; padding: 10px; border-right: 1px solid #000; }
        .totals-data { flex: 1; padding: 10px; text-align: right; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 5px; }

        .footer { margin-top: 20px; font-size: 8px; text-align: center; }
        
        .logo { max-width: 200px; display: block; margin-bottom: 10px; }
        
        @media print {
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="document-type">X</div>
    
    <div class="header">
        <div class="company-data">
            <img src="/images/logo_final.jpg" alt="Logo" class="logo">
            <p><strong>Razón social:</strong> {{ $branch->name ?? 'R-EPARACIONES NoA' }}</p>
            <p><strong>Dirección:</strong> {{ $branch->address ?? 'COLO' }}</p>
            <p><strong>Teléfono:</strong> {{ $branch->phone ?? '' }}</p>
            <p><strong>Correo:</strong> {{ $branch->email ?? '' }}</p>
        </div>
        <div class="invoice-info">
            <h2 style="margin:0;">TICKET N°{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</h2>
            <p style="font-size:14px; font-weight:bold;">Comprobante</p>
            <p>{{ date('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="client-section">
        <div class="client-data">
            <p><strong>Datos del cliente</strong></p>
            <p><strong>Nombre:</strong> {{ $order->client->name }}</p>
            <p><strong>Domicilio:</strong> {{ $order->client->address }}</p>
            <p><strong>Teléfono:</strong> {{ $order->client->phone }}</p>
            <p><strong>Correo:</strong> {{ $order->client->email }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Código</th>
                <th style="width: 40%;">Concepto</th>
                <th style="width: 10%;">Cantidad</th>
                <th style="width: 15%;">P. Unitario</th>
                <th style="width: 10%;">Desc.(%)</th>
                <th style="width: 5%;">IVA</th>
                <th style="width: 10%;">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->id }}</td>
                <td>Finalización de la orden N° {{ $order->id }} - {{ $order->job }}</td>
                <td>1</td>
                <td>${{ number_format($order->budget, 2) }}</td>
                <td>0.00</td>
                <td>0.00</td>
                <td>${{ number_format($order->budget, 2) }}</td>
            </tr>
            <!-- Empty rows to fill space -->
            @for($i=0; $i<10; $i++)
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            @endfor
            <tr class="table-row-end">
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>

    <div class="totals-section">
        <div class="payment-method">
            <p><strong>Efectivo:</strong> ${{ number_format($order->budget - $order->advance, 2) }}</p>
        </div>
        <div class="totals-data">
            <div class="total-row"><span><strong>Subtotal</strong></span> <span>${{ number_format($order->budget, 2) }}</span></div>
            <div class="total-row"><span><strong>Adelanto</strong></span> <span>-${{ number_format($order->advance, 2) }}</span></div>
            <div class="total-row" style="font-size: 14px; margin-top: 10px;"><span><strong>Importe</strong></span> <span><strong>${{ number_format($order->budget - $order->advance, 2) }}</strong></span></div>
        </div>
    </div>

    <div class="footer">
        Este documento contiene información de propiedad exclusiva de {{ $branch->name ?? 'Reparaciones NoA' }}. Esta información es personal y no puede ser difundida. Documento generado por la plataforma de gestión Gestioo.com, desarrollada por UniversoCreativo.
        <br>Página 1/1
    </div>
</body>
</html>
