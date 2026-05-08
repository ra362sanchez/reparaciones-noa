<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de Órdenes - {{ $branch->name ?? 'Taller' }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1e293b; margin: 0; padding: 20px; font-size: 11px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; }
        .logo-container { background: #000; padding: 10px; border-radius: 4px; }
        .logo { height: 45px; }
        .info { text-align: right; }
        .info h2 { margin: 0; font-size: 14px; text-transform: uppercase; color: #0f172a; }
        .info p { margin: 2px 0; color: #64748b; font-size: 10px; }
        
        .area-section { margin-bottom: 25px; }
        .area-title { background: #f8fafc; padding: 6px 10px; border-left: 4px solid #3b82f6; font-weight: 800; font-size: 12px; margin-bottom: 10px; text-transform: uppercase; display: flex; align-items: center; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { background: #f1f5f9; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 9px; padding: 8px 6px; border: 1px solid #cbd5e1; text-align: left; }
        td { padding: 8px 6px; border: 1px solid #cbd5e1; color: #334155; }
        
        .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 8px; font-weight: 700; text-transform: uppercase; }
        .badge-gray { background: #e2e8f0; color: #475569; }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <div class="logo-container">
            <img src="/images/LOGO3.png" class="logo" alt="Logo" onerror="this.src='https://via.placeholder.com/200x80/000000/FFFFFF?text=NoA'">
        </div>
        <div class="info">
            <h2>ÓRDENES DE {{ $branch->name ?? 'ALVARO SANCHEZ RAMIREZ' }}</h2>
            <p>(Solo pendientes, no incluye órdenes en salida)</p>
            <p>Fecha Impresión: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    @if($orders->isEmpty())
        <div style="text-align:center; padding: 40px; color: #64748b; font-size: 14px; border: 1px dashed #cbd5e1; border-radius: 8px;">
            Ninguna orden pendiente encontrada para imprimir.
        </div>
    @endif

    @foreach($orders as $area => $areaOrders)
        <div class="area-section">
            <div class="area-title">
                ÁREAS: {{ $area ?: 'Sin Área' }} ({{ count($areaOrders) }})
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="30">P.</th>
                        <th width="30">N°</th>
                        <th width="70">INGRESO</th>
                        <th width="70">ENTREGA</th>
                        <th width="80">ESTADO</th>
                        <th width="100">SERIE/IMEI</th>
                        <th width="120">EQUIPO</th>
                        <th width="120">CLIENTE</th>
                        <th>TRABAJO</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($areaOrders as $order)
                        <tr>
                            <td style="text-align:center;">
                                @if($order->priority === 'alta') <span style="color:#ef4444;">●</span> @else — @endif
                            </td>
                            <td style="font-weight:700; text-align:center;">{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td style="{{ $order->promised_date && \Carbon\Carbon::parse($order->promised_date)->isPast() ? 'color:#ef4444; font-weight:700;' : '' }}">
                                {{ $order->promised_date ? \Carbon\Carbon::parse($order->promised_date)->format('d/m/Y') : '—' }}
                            </td>
                            <td>{{ $order->status }}</td>
                            <td style="font-size:10px;">{{ $order->password ?: 'GÉNERICO' }}</td>
                            <td style="font-weight:700;">
                                {{ $order->equipment->brand->name ?? '' }} {{ $order->equipment->deviceModel->name ?? '' }}
                            </td>
                            <td>{{ $order->client->name ?? '—' }}</td>
                            <td style="font-size:10px;">{{ $order->job }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

</body>
</html>
