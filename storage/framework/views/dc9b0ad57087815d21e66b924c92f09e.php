<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta - <?php echo e($product->name); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background-color: #f3f4f6; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        
        /* Contenedor de la etiqueta (Tamaño ajustable para etiquetas de ~50x25mm) */
        .label-container {
            background-color: white;
            width: 60mm; 
            height: 30mm;
            padding: 4mm;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 2px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2mm;
        }

        .product-name {
            font-size: 8pt;
            font-weight: 600;
            color: #000;
            text-transform: uppercase;
            max-width: 65%;
            line-height: 1.1;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price {
            font-size: 9pt;
            font-weight: 800;
            color: #000;
        }

        .barcode-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-grow: 1;
            justify-content: center;
        }

        .barcode-svg {
            width: 100%;
            height: 12mm;
            margin-bottom: 1mm;
        }

        .barcode-svg svg {
            width: 100%;
            height: 100%;
        }

        .barcode-number {
            font-family: Arial, sans-serif;
            font-size: 7pt;
            letter-spacing: 2px;
            color: #000;
            font-weight: 500;
        }

        /* Estilos de impresión */
        @media print {
            @page {
                size: auto;
                margin: 0;
            }
            body { 
                background-color: white; 
                height: auto;
                width: auto;
                display: block;
                padding: 0;
            }
            .label-container {
                width: 60mm;
                height: 30mm;
                box-shadow: none;
                padding: 3mm;
                border: none;
                margin: 0;
            }
            .no-print { display: none; }
            .no-print-toolbar { display: none; }
        }

        .no-print-toolbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-print { background: #2563eb; color: white; }
        .btn-print:hover { background: #1d4ed8; }
        .btn-back { background: #4b5563; color: white; }
    </style>
</head>
<body>

    <div class="no-print-toolbar no-print">
        <button onclick="window.print()" class="btn btn-print">🖨️ Imprimir Etiqueta</button>
        <button onclick="window.close()" class="btn btn-back">Cerrar</button>
    </div>

    <div class="label-container">
        <div class="header">
            <div class="product-name"><?php echo e($product->name); ?></div>
            <div class="product-price">$<?php echo e(number_format($product->selling_price, 2, ',', '.')); ?></div>
        </div>

        <div class="barcode-section">
            <div class="barcode-svg">
                <?php echo $barcodeHtml; ?>

            </div>
            <div class="barcode-number">
                <?php echo e($product->barcode ?? $product->sku); ?>

            </div>
        </div>
    </div>

    <script>
        // Auto-print al cargar
        window.onload = function() {
            setTimeout(() => {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/products/barcode.blade.php ENDPATH**/ ?>