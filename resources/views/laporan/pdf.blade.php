<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin: 0 0 4px 0; color: #6b21a8; }
        .meta { font-size: 10px; color: #475569; margin-bottom: 12px; border-bottom: 1px solid #fbcfe8; padding-bottom: 8px; }
        .summary { font-weight: bold; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e9d5ff; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background-color: #fdf2f8; color: #831843; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $judul }}</h1>
    <div class="meta">
        Sistem Manajemen Inventaris & Penyewaan Perlengkapan Rias Pengantin<br>
        Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
        | Diekspor: {{ now()->format('d/m/Y H:i') }}
    </div>

    <div class="summary">{{ $summaryText }}</div>

    <table>
        <thead>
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
                    <td colspan="{{ count($headers) }}" style="text-align:center;">Tidak ada data pada rentang tanggal yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
