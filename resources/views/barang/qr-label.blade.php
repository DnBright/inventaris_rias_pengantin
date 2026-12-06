<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label QR Code Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdf2f8;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .label-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 14px;
        }
        .qr-tag {
            background: #ffffff;
            border: 1.5px dashed #db2777;
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            break-inside: avoid;
        }
        .qr-tag-header {
            font-size: 11px;
            font-weight: 700;
            color: #6b21a8;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 6px;
        }
        .qr-tag-code {
            font-size: 16px;
            font-weight: 700;
            color: #831843;
        }
        .qr-tag-name {
            font-size: 12px;
            color: #475569;
            margin-top: 2px;
        }
        @media print {
            body { background: #ffffff; }
            .no-print { display: none !important; }
            .container { max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h1 class="h5 mb-0 fw-bold" style="color: #6b21a8;">Label Tag QR Code Perlengkapan Rias Pengantin</h1>
            <small class="text-muted">Potong sesuai garis putus-putus untuk ditempel pada kotak/gantungan perlengkapan.</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-sm text-white" style="background: #db2777;">Cetak Sekarang</button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
        </div>
    </div>

    <div class="label-grid">
        @foreach($items as $entry)
            @php($item = $entry['barang'])
            <div class="qr-tag">
                <div class="qr-tag-header">Bridal &amp; Salon Inventory</div>
                <div class="my-1">{!! $entry['qrSvg'] !!}</div>
                <div class="qr-tag-code">{{ $item->kode_barang }}</div>
                <div class="small font-monospace text-muted">{{ $item->qr_code }}</div>
                <div class="qr-tag-name">{{ $item->nama_barang }}</div>
                <div class="small mt-1" style="color: #db2777;">{{ $item->kategori->nama_kategori }}</div>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>
