<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap {{ $group->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h2>Rekap Split Bill: {{ $group->name }}</h2>
    <p>Tanggal: {{ $group->event_date }}</p>
    @if($group->notes)<p>Catatan: {{ $group->notes }}</p>@endif
    <p>Anggota: {{ $group->members->pluck('name')->join(', ') ?: '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>Tagihan</th>
                <th>Ditalangi</th>
                <th>Anggota</th>
                <th>Bagian</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($group->expenses as $expense)
                @foreach($expense->splits as $split)
                    <tr>
                        <td>{{ $expense->title }}</td>
                        <td>{{ $expense->paidBy->name }}</td>
                        <td>{{ $split->member->name }}</td>
                        <td>Rp {{ number_format($split->share_amount, 0, ',', '.') }}</td>
                        <td>{{ $split->is_paid ? 'Lunas' : 'Belum Bayar' }}</td>
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="5">Belum ada data tagihan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>