<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Split Bill App</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 24px auto; padding: 0 16px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 16px; margin-bottom: 20px; }
        .alert { background: #e8f5e9; padding: 10px; border-radius: 6px; margin-bottom: 16px; }
        input, select, button { padding: 6px 10px; margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .btn-pdf { display: inline-block; margin-bottom: 8px; padding: 6px 10px; background: #1f2937; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
    <h1>Aplikasi Split Bill</h1>

    <div style="margin-bottom: 16px;">
        Halo, <strong>{{ auth()->user()->name }}</strong>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h3>Buat Grup Patungan</h3>
        <form action="{{ route('groups.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nama grup (misal: Makan Siang)" required>
            <input type="date" name="event_date" value="{{ date('Y-m-d') }}" required>
            <input type="text" name="notes" placeholder="Catatan (opsional)">
            <button type="submit">Simpan Grup</button>
        </form>
    </div>

    @foreach($groups as $group)
        <div class="card">
            <h2>{{ $group->name }} <small>({{ $group->event_date }})</small></h2>
            <a href="{{ route('groups.pdf', $group) }}" class="btn-pdf">Download PDF</a>

            @if($group->notes)<p>{{ $group->notes }}</p>@endif

            <h4>Anggota</h4>
            <form action="{{ route('members.store', $group) }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Nama anggota" required>
                <button type="submit">+ Anggota</button>
            </form>
            <p>Daftar: {{ $group->members->pluck('name')->join(', ') ?: 'Belum ada anggota' }}</p>

            @if($group->members->count() > 0)
                <h4>Tambah Tagihan</h4>
                <form action="{{ route('expenses.store', $group) }}" method="POST">
                    @csrf
                    <input type="text" name="title" placeholder="Item tagihan (misal: Ayam Geprek)" required>
                    <input type="number" name="amount" placeholder="Nominal" min="1" required>
                    <input type="number" name="extra_fee" placeholder="Pajak/Admin (opsional)" min="0">
                    <select name="paid_by_id" required>
                        <option value="">-- Dibayar oleh --</option>
                        @foreach($group->members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                    <div>
                        <strong>Bagi ke:</strong>
                        @foreach($group->members as $member)
                            <label>
                                <input type="checkbox" name="member_ids[]" value="{{ $member->id }}" checked>
                                {{ $member->name }}
                            </label>
                        @endforeach
                    </div>
                    <button type="submit">Hitung & Simpan Tagihan</button>
                </form>
            @endif

            <h4>Rincian Patungan</h4>
            <table>
                <thead>
                    <tr>
                        <th>Tagihan</th>
                        <th>Ditalangi</th>
                        <th>Anggota</th>
                        <th>Bagian</th>
                        <th>Status</th>
                        <th>Aksi</th>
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
                                <td>
                                    <form action="{{ route('splits.toggle', $split) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit">Ubah Status</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="6">Belum ada tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach
</body>
</html>