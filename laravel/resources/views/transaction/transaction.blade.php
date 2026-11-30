@extends('layouts.app')

@section('title')
    Transaksi | Catshop Admin
@endsection

@section('content')

    <h3>Transaction</h3>

    <a class="btn btn-tambah" href="{{ route('transaction.print') }}">Cetak</a>

    <table class="table-data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->created_at?->format('d-m-Y H:i') }}</td>
                    <td>{{ $transaction->nama }}</td>
                    <td>{{ $transaction->category?->nama ?? 'Kategori dihapus' }}</td>
                    <td>Rp {{ number_format((float) $transaction->harga, 0, ',', '.') }}</td>
                    <td>{{ $transaction->status }}</td>

                    <td>
                        <button
                            class="btn_detail"
                            data-tanggal="{{ $transaction->created_at?->format('d-m-Y H:i') }}"
                            data-nama="{{ $transaction->nama }}"
                            data-kategori="{{ $transaction->category?->nama ?? 'Kategori dihapus' }}"
                            data-harga="{{ $transaction->harga }}"
                            data-status="{{ $transaction->status }}"
                            data-nomorhp="{{ $transaction->nomorhp }}"
                            data-alamat="{{ $transaction->alamat }}"
                            onclick="showDetails(this)">
                            Detail
                        </button>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" align="center">
                        Tidak ada data
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection


