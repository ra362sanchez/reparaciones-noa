<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Rápido - Orden #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            font-size: 12px;
            line-height: 1.4;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .logo-section {
            width: 45%;
        }
        .logo-container {
            background-color: #000;
            padding: 10px;
            border-radius: 4px;
            display: inline-block;
        }
        .logo-container img {
            max-width: 200px;
            display: block;
        }
        .info-section {
            width: 50%;
            text-align: right;
        }
        .info-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #000;
        }
        .info-detail {
            font-size: 11px;
            color: #666;
            margin-bottom: 10px;
        }
        .order-number {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }
        .barcode-section {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }
        .barcode-container img {
            height: 40px;
            width: auto;
        }
        .qr-container img {
            width: 70px;
            height: 70px;
        }

        .data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-top: 1px solid #ccc;
            border-left: 1px solid #ccc;
            margin-bottom: 0px;
        }
        .grid-header {
            background-color: #f3f4f6;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            border-right: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
        }
        .grid-content {
            padding: 8px 10px;
            border-right: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
            min-height: 80px;
        }
        .field {
            margin-bottom: 3px;
        }
        .label {
            font-weight: bold;
        }

        .full-width-row {
            border-left: 1px solid #ccc;
            border-right: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
            padding: 8px 10px;
        }
        
        .footer {
            margin-top: 40px;
            border-top: 2px solid #333;
            padding-top: 5px;
            font-size: 9px;
            color: #666;
            position: relative;
        }
        .disclaimer {
            text-align: left;
            padding-right: 50px;
        }
        .page-number {
            position: absolute;
            right: 0;
            top: 5px;
            font-weight: bold;
        }

        .no-print {
            background: #4b5563;
            padding: 10px;
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        .btn-print {
            background: #fbbf24;
            color: #000;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">Imprimir Reporte</button>
        <button onclick="window.close()" style="background:#ef4444;color:white;border:none;padding:8px 20px;border-radius:5px;cursor:pointer;font-weight:bold;">Cerrar</button>
    </div>

    <div class="container">
        <div class="header">
            <div class="logo-section">
                <div class="logo-container">
                    <img src="{{ asset('images/LOGO3.png') }}" alt="Logo">
                </div>
            </div>
            <div class="info-section">
                <div class="info-title">INFORME DE TRABAJO</div>
                <div class="info-detail">Fecha Impresión: {{ now()->format('d/m/Y H:i') }}</div>
                <div class="order-number">Orden N° {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                
                <div class="barcode-section" style="flex-direction: row; justify-content: flex-end;">
                    <div class="barcode-container">
                        <img src="https://barcode.tec-it.com/barcode.ashx?code=Code128&data={{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}" alt="Barcode">
                    </div>
                    <div class="qr-container" style="margin-left: 15px;">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ url('/ordenes/'.$order->id) }}" alt="QR Code">
                    </div>
                </div>
            </div>
        </div>

        <div class="data-grid">
            <div class="grid-header">DATOS DEL CLIENTE</div>
            <div class="grid-header">DATOS DEL EQUIPO</div>
            
            <div class="grid-content">
                <div class="field"><span class="label">Cliente:</span> {{ $order->client->name }} {{ $order->client->surname }}</div>
                <div class="field"><span class="label">Teléfono:</span> {{ $order->client->phone }}</div>
                <div class="field"><span class="label">Correo:</span> {{ $order->client->email }}</div>
                <div class="field"><span class="label">Dirección:</span> {{ $order->client->address ?? 'N/A' }}</div>
            </div>
            
            <div class="grid-content">
                <div class="field"><span class="label">Marca:</span> {{ $order->equipment->brand->name ?? 'N/A' }} <span class="label">Modelo:</span> {{ $order->equipment->deviceModel->name ?? 'N/A' }}</div>
                <div class="field"><span class="label">Tipo:</span> {{ $order->equipment->deviceType->name ?? 'N/A' }} <span class="label">Serie/IMEI:</span> {{ $order->equipment->serial_number ?? 'Genérico' }}</div>
                <div class="field"><span class="label">Fecha ingreso:</span> {{ $order->created_at->format('d/m/Y H:i') }} - <span class="label">Fecha prometida:</span> {{ $order->promised_date ? \Carbon\Carbon::parse($order->promised_date)->format('d/m/Y') : 'N/A' }}</div>
                <div class="field"><span class="label">Presupuesto:</span> ${{ number_format($order->budget, 2) }} - <span class="label">Adelanto abonado:</span> ${{ number_format($order->advance, 2) }}</div>
            </div>
        </div>

        <div class="full-width-row">
            <span class="label">Trabajo:</span> {{ $order->job }}
        </div>
        
        <div class="full-width-row">
            <span class="label">Descripción del estado general:</span> {{ $order->general_description ?? 'equipo en buen estado' }}
        </div>

        <div class="footer">
            <div class="disclaimer">
                Este documento contiene información de propiedad exclusiva de R-EPARACIONES NoA esta información es personal y no puede ser difundida. Documento generado por la plataforma de gestión {{ config('app.name', 'Gestioo.com') }}, desarrollada por UniversoCreativo.
            </div>
            <div class="page-number">1 / 1</div>
        </div>
    </div>
</body>
</html>
