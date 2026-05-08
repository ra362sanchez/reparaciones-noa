<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket N° {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page { margin: 0; size: 80mm 200mm; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 10px;
            width: 72mm;
            margin: 0 auto;
            padding: 5mm 0;
            color: #000;
            line-height: 1.2;
        }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 4mm 0; }
        
        .header img {
            max-width: 100%;
            height: auto;
            margin-bottom: 2mm;
        }
        .company-name { font-weight: bold; font-size: 12px; margin-bottom: 1mm; display: block; }
        .branch-info { font-size: 8px; margin-bottom: 2mm; display: block; }

        .order-title { font-weight: bold; font-size: 11px; text-transform: uppercase; border-top: 1px solid #000; border-bottom: 1px solid #000; padding: 1mm 0; margin-bottom: 2mm; }
        
        .row { display: flex; justify-content: space-between; margin-bottom: 0.5mm; }
        .label { font-weight: bold; }
        .value { text-align: right; flex: 1; padding-left: 2mm; }

        .section-title { font-weight: bold; text-transform: uppercase; text-decoration: underline; margin: 3mm 0 1mm 0; display: block; }
        
        .footer { margin-top: 5mm; font-size: 8px; }
        .qr-box { margin: 5mm 0; }
        .qr-box img { width: 40mm; }

        @media print {
            .no-print { display: none; }
            body { width: 72mm; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 10px;">
        <button onclick="window.print()" style="padding: 10px; background: #000; color: #fff; border: none; cursor: pointer;">Imprimir Ticket</button>
    </div>

    <div class="header text-center">
        <img src="/images/logo_final.jpg" alt="Logo" onerror="this.src='/images/logo_final.jpg'">
        <span class="company-name">REPARACIONES NOA</span>
        <span class="branch-info">
            {{ $branch->name ?? 'SANTA MARIA COLOTEPEC' }}<br>
            {{ $branch->address ?? '' }}
        </span>
        <span class="order-title">ORDEN DE TRABAJO N° {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
        <div style="font-size: 9px;">
            Fecha Impresión: {{ now()->format('d/m/Y H:i') }}<br>
            Adelanto: ${{ number_format($order->advance, 2) }}
        </div>
    </div>

    <div class="divider"></div>

    <span class="section-title">Datos del Cliente</span>
    <div class="row"><span class="label">Nombre:</span><span class="value">{{ $order->client->name }} {{ $order->client->surname }}</span></div>
    <div class="row"><span class="label">Tel:</span><span class="value">{{ $order->client->phone }}</span></div>
    <div class="row"><span class="label">Email:</span><span class="value">{{ $order->client->email }}</span></div>
    <div class="row"><span class="label">Dir:</span><span class="value">{{ $order->client->address }}</span></div>

    <span class="section-title">Datos del Equipo</span>
    <div class="row"><span class="label">Marca:</span><span class="value">{{ $order->equipment->brand->name }}</span></div>
    <div class="row"><span class="label">Modelo:</span><span class="value">{{ $order->equipment->deviceModel->name }}</span></div>
    <div class="row"><span class="label">Tipo:</span><span class="value">{{ $order->equipment->deviceType->name }}</span></div>
    <div class="row"><span class="label">Serie/IMEI:</span><span class="value">{{ $order->equipment->serial_number }}</span></div>

    <div class="divider"></div>

    <span class="section-title">Información de la Orden</span>
    <div class="row"><span class="label">Trabajo:</span><span class="value">{{ $order->job }}</span></div>
    <div class="row"><span class="label">Estado Gral:</span><span class="value">{{ $order->general_description }}</span></div>
    <div class="row"><span class="label">Prioridad:</span><span class="value">{{ $order->priority }}</span></div>
    <div class="row"><span class="label">Presupuesto:</span><span class="value">${{ number_format($order->budget, 2) }}</span></div>
    
    <div class="row" style="margin-top: 2mm;"><span class="label">Fecha Prometida:</span><span class="value">{{ $order->promised_date ? \Carbon\Carbon::parse($order->promised_date)->format('d/m/Y') : '-' }}</span></div>

    <div class="qr-box text-center">
        <img src="https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl={{ urlencode(url('/ordenes/' . $order->id)) }}&choe=UTF-8" alt="QR Tracking">
        <br><span style="font-size: 8px;">Escanee para seguir su orden</span>
    </div>

    <div class="footer text-center">
        ¡Gracias por su confianza!<br>
        www.reparacionesnoa.com
    </div>

    <script>
        window.addEventListener('load', function() {
            // setTimeout(() => window.print(), 500);
        });
    </script>
</body>
</html>
