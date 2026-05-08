<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta - Orden #{{ $order->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #e2e8f0; /* Slate background to see the label */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .label-card {
            background: white;
            width: 450px; /* Use pixels for screen visibility */
            height: 450px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            position: relative;
        }
        .label-wrapper {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
        }
        .header-info {
            width: 100%;
            font-size: 14px;
            font-weight: bold;
            line-height: 1.3;
            text-align: left;
        }
        .order-title {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }
        .qr-container {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qr-container img {
            width: 250px;
            height: 250px;
        }
        .job-info {
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            padding-top: 10px;
        }

        /* Print Settings */
        @media print {
            body {
                background: white;
                min-height: auto;
            }
            .label-card {
                width: 50mm;
                height: 50mm;
                padding: 3mm;
                box-shadow: none;
                position: static;
            }
            .header-info { font-size: 7px; }
            .order-title { font-size: 12px; }
            .qr-container img { width: 30mm; height: 30mm; }
            .job-info { font-size: 8px; }
            .no-print { display: none !important; }
        }
        .no-print {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #4b5563;
            padding: 5px;
            display: flex;
            justify-content: center;
            z-index: 100;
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
        <button onclick="window.print()" style="background:#fbbf24; border:none; padding:4px 10px; border-radius:3px; cursor:pointer; font-weight:bold; font-size:10px;">Imprimir</button>
        <button onclick="window.close()" style="background:#ef4444; color:white; border:none; padding:4px 10px; border-radius:3px; cursor:pointer; font-weight:bold; font-size:10px; margin-left:5px;">Cerrar</button>
    </div>

    <div class="label-card">
        <div class="label-wrapper">
            <div class="header-info">
                <div>{{ $order->equipment->brand->name ?? '' }} {{ $order->equipment->deviceModel->name ?? '' }} [{{ $order->equipment->deviceType->name ?? 'Genérico' }}]</div>
                <div style="text-transform: capitalize;">{{ $order->client->name }} {{ $order->client->surname }}</div>
            </div>

            <div class="order-title">Orden N° {{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>

            <div class="qr-container">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ url('/ordenes/'.$order->id) }}" alt="QR Code">
            </div>

            <div class="job-info">
                TRABAJO: {{ $order->job }}
            </div>
        </div>
    </div>

    <script>
        // Auto print might be too annoying, letting user click print for now
    </script>
</body>
</html>
