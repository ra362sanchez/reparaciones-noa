<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Niveles de Acceso</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 30px; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .subtitle { font-size: 11px; color: #555; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #1e293b; color: #fff; }
        th { padding: 8px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 8px 12px; border-bottom: 1px solid #e2e8f0; }
        tr:nth-child(even) { background: #f8fafc; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 10px; font-weight: 600; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; text-align: right; }
        @media print {
            body { padding: 10px; }
            .no-print { display: none; }
        }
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

    <h1>Niveles de Acceso</h1>
    <p class="subtitle">Exportado el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Nivel de Acceso</th>
                <th>Descripción</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($accessLevels as $level)
            <tr>
                <td><strong>{{ $level['name'] }}</strong></td>
                <td>{{ $level['description'] ?? '—' }}</td>
                <td>
                    <span class="badge {{ $level['active'] ? 'badge-active' : 'badge-inactive' }}">
                        {{ $level['active'] ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align:center;color:#888;padding:20px;">
                    Sin datos disponibles
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Total: {{ count($accessLevels) }} nivel(es) de acceso</p>

    <script>
        // Auto-trigger print dialog on load
        window.addEventListener('load', function() {
            setTimeout(function() { window.print(); }, 400);
        });
    </script>
</body>
</html>
