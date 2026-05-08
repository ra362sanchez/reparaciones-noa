<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Orden de Trabajo N° {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page { size: A4; margin: 0; }
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: #000; margin: 0; padding: 15mm; background: #fff; line-height: 1.2; }
        
        .copy-container { width: 100%; border-bottom: 1px dashed #999; padding-bottom: 20px; margin-bottom: 20px; position: relative; }
        .copy-container:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        
        /* GTALLER Header Section */
        .gtaller-header { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 10px; border-bottom: 1px solid #000; padding-bottom: 5px; }
        .gtaller-logo { width: 80px; }
        .gtaller-text { flex: 1; font-size: 8px; color: #333; }
        .gtaller-title { font-weight: bold; font-size: 14px; color: #000; display: block; }

        /* Main Header */
        .header-main { display: flex; justify-content: space-between; align-items: stretch; margin-bottom: 2px; }
        .logo-box { background: #000; padding: 10px; width: 280px; display: flex; align-items: center; justify-content: center; }
        .logo-box img { max-width: 100%; max-height: 60px; }
        
        .header-meta { flex: 1; padding-left: 15px; display: flex; flex-direction: column; justify-content: center; align-items: flex-end; }
        .copy-type { font-weight: bold; font-size: 12px; text-transform: uppercase; }
        .print-date { font-size: 9px; margin-bottom: 2px; }
        .order-id { font-size: 16px; font-weight: bold; }
        .barcode-placeholder { margin-top: 5px; text-align: right; }
        .barcode-placeholder img { height: 30px; }

        .branch-line { font-size: 9px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; }

        /* Table Structure */
        table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        th, td { border: 0.5px solid #666; padding: 3px 6px; text-align: left; vertical-align: top; }
        .bg-gray { background-color: #e5e7eb; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        
        .col-label { font-weight: bold; width: 60px; display: inline-block; }
        .data-row { display: flex; gap: 10px; border-bottom: 0.5px solid #eee; padding: 2px 0; }
        .data-row:last-child { border-bottom: none; }

        /* Specific Sections */
        .tracking-box { border: 1px solid #000; padding: 5px; margin-top: 5px; text-align: left; }
        .tracking-title { font-weight: bold; text-transform: uppercase; text-align: center; display: block; border-bottom: 1px solid #000; margin-bottom: 5px; padding-bottom: 2px; }
        
        .footer-terms { font-size: 7px; color: #333; margin-top: 5px; line-height: 1.1; }

        /* Pattern Grid */
        .pattern-container { border: 0.5px solid #666; display: flex; align-items: center; justify-content: center; padding: 5px; }
        .pattern-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; width: 60px; height: 60px; }
        .dot { width: 6px; height: 6px; background: #ccc; border-radius: 50%; justify-self: center; align-self: center; }

        @media print {
            .no-print { display: none; }
            body { padding: 5mm; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:20px; text-align: center;">
        <button onclick="window.print()" style="padding:10px 20px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Imprimir Documento
        </button>
    </div>

    @foreach(['ORDEN PARA EL CLIENTE', 'ORDEN PARA LA EMPRESA'] as $copyType)
    <div class="copy-container">
        @if($copyType == 'ORDEN PARA LA EMPRESA')
        <div class="gtaller-header">
            <div class="gtaller-logo">
                <img src="https://via.placeholder.com/80x40?text=GTALLER" alt="GTALLER">
            </div>
            <div class="gtaller-text">
                <span class="gtaller-title">GTALLER</span>
                APP MÓVIL PARA SEGUIR TUS ÓRDENES. Descarga ahora la aplicación GTALLER desde Google Play o Appstore. Luego escanea el código QR para agendar la orden de trabajo y ver el estado de tu equipo en tiempo real.
                <br>Este documento contiene información de propiedad exclusiva de R-EPARACIONES NOA...
            </div>
        </div>
        @endif

        <div class="header-main">
            <div class="logo-section">
            <img src="/images/logo_final.jpg" alt="Reparaciones NoA" onerror="this.src='https://via.placeholder.com/260x60/000000/FFFFFF?text=Reparaciones+NoA'">
        </div>
            <div class="header-meta">
                <div class="copy-type">{{ $copyType }}</div>
                <div class="print-date">Fecha Impresión: {{ now()->format('d/m/Y H:i') }}</div>
                <div class="order-id">Orden N° {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div style="display: flex; align-items: flex-start; gap: 10px;">
                    <div class="barcode-placeholder">
                        <img src="https://barcode.tec-it.com/barcode.ashx?data={{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}&code=Code128&translate-esc=true" alt="Barcode">
                    </div>
                    <div class="qr-placeholder">
                        <img src="https://chart.googleapis.com/chart?chs=60x60&cht=qr&chl={{ urlencode(url('/ordenes/' . $order->id)) }}&choe=UTF-8" style="width: 50px;" alt="QR">
                    </div>
                </div>
            </div>
        </div>

        <div class="branch-line">R-EPARACIONES NoA | {{ $branch->name ?? 'SUCURSAL CENTRAL' }}</div>

        <table>
            <tr>
                <td class="bg-gray" style="width: 50%;">DATOS DEL CLIENTE</td>
                <td class="bg-gray" style="width: 50%;">DATOS DEL EQUIPO</td>
            </tr>
            <tr>
                <td>
                    <div><span class="col-label">Nombre:</span> {{ $order->client->name }} {{ $order->client->surname }}</div>
                    <div><span class="col-label">Teléfono:</span> {{ $order->client->phone }}</div>
                    <div><span class="col-label">Correo:</span> {{ $order->client->email }}</div>
                    <div><span class="col-label">Dirección:</span> {{ $order->client->address }}</div>
                </td>
                <td>
                    <div style="display: flex; justify-content: space-between;">
                        <div style="flex: 1;">
                            <div><span class="col-label">Marca:</span> {{ $order->equipment->brand->name }} <span class="col-label">Modelo:</span> {{ $order->equipment->deviceModel->name }}</div>
                            <div><span class="col-label">Serie/IMEI:</span> {{ $order->equipment->serial_number }}</div>
                            <div><span class="col-label">Ingreso:</span> {{ $order->created_at->format('d/m/Y H:i') }} - <span class="col-label">F. prometida:</span> {{ $order->promised_date ? \Carbon\Carbon::parse($order->promised_date)->format('d/m/Y') : '-' }}</div>
                            <div><span class="col-label">Presupuesto:</span> ${{ number_format($order->budget, 2) }} - <span class="col-label">Adelanto:</span> ${{ number_format($order->advance, 2) }}</div>
                            @if($copyType == 'ORDEN PARA LA EMPRESA')
                            <div><span class="col-label">Contraseña:</span> {{ $order->password ?? 'N/A' }}</div>
                            @endif
                        </div>
                        @if($copyType == 'ORDEN PARA LA EMPRESA')
                        <div class="pattern-container">
                            <div class="pattern-grid">
                                @for($i=0; $i<9; $i++) <div class="dot"></div> @endfor
                            </div>
                        </div>
                        @endif
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="col-label">Trabajo:</span> {{ $order->job }}
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="col-label">Descripción del estado general:</span> {{ $order->general_description }}
                </td>
            </tr>
        </table>

        @if($copyType == 'ORDEN PARA EL CLIENTE')
        <div class="tracking-box">
            <span class="tracking-title">CONSULTE LOS AVANCES DE ESTA ORDEN DE TRABAJO POR INTERNET, MEDIANTE NUESTRO SITIO WEB</span>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>Ingrese al sitio web <b>WWW.GTALLER.COM.AR</b> e ingrese el siguiente código.</div>
                <div style="padding: 2px 10px; border: 1px solid #000;">Código: <b>UBCL{{ 3700000 + $order->id }}</b></div>
            </div>
        </div>
        @endif

        <div class="footer-terms">
            Términos y condiciones: 1) Para retirar el equipo es indispensable presentar esta orden de trabajo. ¡Consérvala! 2) El equipo deberá ser retirado en un plazo máximo de 30 días, pasado dicho tiempo el cliente perderá todo derecho sobre el mismo. 3) Al dejar el equipo en reparación el cliente acepta estas condiciones.
        </div>
        
        <div style="display: flex; justify-content: flex-end; margin-top: 5px;">
            <div style="border-top: 0.5px solid #000; width: 200px; text-align: center; padding-top: 2px; font-size: 8px;">
                Firma en total conformidad, {{ $order->client->name }} {{ $order->client->surname }}
            </div>
        </div>
    </div>
    @endforeach

</body>
</html>
