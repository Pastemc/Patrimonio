<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #10b981;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #10b981;
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header h2 {
            font-size: 16px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 10px;
            color: #999;
        }
        
        .info-box {
            background: #f3f4f6;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-box table {
            width: 100%;
        }
        
        .info-box td {
            padding: 5px;
        }
        
        .info-box .label {
            font-weight: bold;
            color: #10b981;
        }
        
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table.data-table thead {
            background: #10b981;
            color: white;
        }
        
        table.data-table th {
            padding: 8px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }
        
        table.data-table td {
            padding: 6px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 8px;
        }
        
        table.data-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        
        .status-badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 7px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-disponible { background: #d1fae5; color: #065f46; }
        .status-en-uso { background: #dbeafe; color: #1e40af; }
        .status-mantenimiento { background: #fef3c7; color: #92400e; }
        .status-baja { background: #fee2e2; color: #991b1b; }
        
        .condition-badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 7px;
            font-weight: bold;
            display: inline-block;
        }
        
        .condition-excelente { background: #d1fae5; color: #065f46; }
        .condition-bueno { background: #a7f3d0; color: #065f46; }
        .condition-regular { background: #fef3c7; color: #92400e; }
        .condition-malo { background: #fecaca; color: #991b1b; }
        .condition-inoperativo { background: #fee2e2; color: #7f1d1d; }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #10b981;
            text-align: center;
        }
        
        .footer .total-box {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            margin: 10px;
        }
        
        .footer .total-box .value {
            font-size: 18px;
            font-weight: bold;
        }
        
        .footer .total-box .label {
            font-size: 10px;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    
    <div class="header">
        <h1>GERDAGRI</h1>
        <h2>{{ $title }}</h2>
        <p>Generado el: {{ $date }}</p>
    </div>

    <div class="info-box">
        <table>
            <tr>
                <td class="label">Total de Activos:</td>
                <td>{{ $assets->count() }}</td>
                <td class="label">Valor Total:</td>
                <td style="color: #10b981; font-weight: bold;">S/. {{ number_format($totalValue, 2) }}</td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Ubicación</th>
                <th>Marca/Modelo</th>
                <th>Serie</th>
                <th>Estado</th>
                <th>Condición</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $asset)
            <tr>
                <td>{{ $asset->code }}</td>
                <td>{{ $asset->name }}</td>
                <td>{{ $asset->category->name }}</td>
                <td>{{ $asset->location->name }}</td>
                <td>{{ $asset->brand ?? 'N/A' }} / {{ $asset->model ?? 'N/A' }}</td>
                <td>{{ $asset->serial_number ?? 'N/A' }}</td>
                <td>
                    <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $asset->status)) }}">
                        {{ $asset->status }}
                    </span>
                </td>
                <td>
                    <span class="condition-badge condition-{{ strtolower($asset->condition) }}">
                        {{ $asset->condition }}
                    </span>
                </td>
                <td style="text-align: right; font-weight: bold;">S/. {{ number_format($asset->current_value, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="total-box">
            <div class="label">Total de Activos</div>
            <div class="value">{{ $assets->count() }}</div>
        </div>
        <div class="total-box">
            <div class="label">Valor Total</div>
            <div class="value">S/. {{ number_format($totalValue, 2) }}</div>
        </div>
        <p style="margin-top: 20px; color: #999; font-size: 8px;">
            © 2025 GERDAGRI - Sistema de Control de Inventario Patrimonial
        </p>
    </div>

</body>
</html>