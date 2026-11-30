<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Data Transaksi</title>

    <style>
        .table-data {
            border-collapse: collapse;
            width: 100%;
        }

        .table-data tr th,
        .table-data tr td {
            border: 1px solid black;
            font-size: 11pt;
            padding: 10px 20px;
            text-align: center;
        }

        .table-data tr th {
            background-color: #2c3e50;
            color: white;
        }

        .table-data tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h3>Data Transaksi</h3>

    <table class="table-data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Nomor HP</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->created_at?->format('d-m-Y H:i') }}</td>
                    <td>{{ $transaction->nama }}</td>
                    <td>{{ $transaction->category?->nama ?? 'Kategori dihapus' }}</td>
                    <td>Rp {{ number_format((float) $transaction->harga, 0, ',', '.') }}</td>
                    <td>{{ $transaction->status }}</td>
                    <td>{{ $transaction->nomorhp }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" align="center">
                        Tidak ada data
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>


