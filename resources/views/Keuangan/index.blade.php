@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Daftar Pengajuan Masuk (Untuk Keuangan)</h4>

    <div class="card mt-3">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuan as $p)
                    <tr>
                        <td>{{ $p->nama_barang }}</td>
                        <td>{{ $p->jumlah }}</td>
                        <td>{{ $p->satuan }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td>{{ ucfirst($p->status) }}</td>
                        <td>
                            <a href="{{ route('keuangan.approve', $p->id) }}" class="btn btn-success btn-sm">Approve</a>
                            <a href="{{ route('keuangan.reject', $p->id) }}" class="btn btn-danger btn-sm">Tolak</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
