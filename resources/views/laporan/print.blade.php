<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; color: #0f172a; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="p-4">
    <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">{{ $judul }}</h1>
            <div class="small text-muted">
                Sistem Manajemen Inventaris & Penyewaan Perlengkapan Rias Pengantin<br>
                Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
                | Dicetak: {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>
        <div class="no-print d-flex gap-2">
            <button onclick="window.print()" class="btn btn-sm text-white" style="background:#db2777;">Cetak Halaman</button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
        </div>
    </div>

    <p class="small fw-semibold">{{ $summaryText }}</p>

    <table class="table table-bordered table-sm small">
        <thead class="table-light">
            <tr>
                @foreach($headers as $head)
                    <th>{{ $head }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="text-center text-muted py-3">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
