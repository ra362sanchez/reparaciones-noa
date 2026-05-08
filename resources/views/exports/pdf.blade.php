<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            size: {{ count($columns) > 7 ? 'A4 landscape' : 'A4 portrait' }};
            margin: 1cm;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            font-size: {{ count($columns) > 10 ? '9px' : (count($columns) > 7 ? '10px' : '12px') }}; 
            color: #111; 
            padding: 20px; 
        }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .subtitle { font-size: 11px; color: #555; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { background: #1e293b; color: #fff; }
        th { 
            padding: 6px 4px; 
            text-align: left; 
            font-size: {{ count($columns) > 10 ? '8px' : '10px' }}; 
            text-transform: uppercase; 
            letter-spacing: 0.05em; 
            border: 1px solid #000;
        }
        td { 
            padding: 6px 4px; 
            border: 1px solid #e2e8f0; 
            vertical-align: middle; 
            word-wrap: break-word; 
            overflow: hidden;
        }
        tr:nth-child(even) { background: #f8fafc; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; text-align: right; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:16px;">
        <button onclick="window.print()" style="padding:8px 16px;background:#2563eb;color:white;border:none;border-radius:6px;font-size:13px;cursor:pointer;">
            🖨️ Imprimir / Guardar como PDF
        </button>
        <button onclick="history.back()" style="margin-left:8px;padding:8px 16px;background:#64748b;color:white;border:none;border-radius:6px;font-size:13px;cursor:pointer;">
            ← Volver
        </button>
    </div>

    <h1>{{ $title }}</h1>
    <p class="subtitle">Exportado el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                @foreach($columns as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
            <tr>
                @foreach($row as $cell)
                    <td>{{ $cell }}</td>
                @endforeach
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($columns) }}" style="text-align:center;color:#888;padding:20px;">Sin datos disponibles</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Total: {{ count($rows) }} registro(s)</p>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() { window.print(); }, 400);
        });
    </script>
</body>
</html>
