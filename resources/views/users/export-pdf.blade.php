<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios del Sistema</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 30px; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .subtitle { font-size: 11px; color: #555; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #1e293b; color: #fff; }
        th { padding: 8px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 8px 12px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        tr:nth-child(even) { background: #f8fafc; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 10px; font-weight: 600; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; text-align: right; }
        @media print { .no-print { display: none; } body { padding: 10px; } }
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

    <h1>Usuarios del Sistema</h1>
    <p class="subtitle">Exportado el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Nivel de Acceso</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->surname ?? '—' }}</td>
                <td>{{ $user->username ?? '—' }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone ?? '—' }}</td>
                <td>{{ $user->role ?? '—' }}</td>
                <td>
                    <span class="badge {{ $user->access ? 'badge-active' : 'badge-inactive' }}">
                        {{ $user->access ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#888;padding:20px;">Sin datos disponibles</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Total: {{ count($users) }} usuario(s)</p>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() { window.print(); }, 400);
        });
    </script>
</body>
</html>
