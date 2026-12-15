<table class="table mb-0">
    <tr><th>No</th><th>Kode Transaksi</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($data as $t)
    <tr><td>{{ $loop->iteration }}</td><td>{{ $t->kode_transaksi }}</td><td>{{ $t->tanggal->format('d/m/Y') }}</td>
        <td>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td><td><span class="badge bg-success">Sukses</span></td>
        <td><a class="btn btn-sm btn-primary" href="{{ route('penjualan.show', $t->id_transaksi) }}"><i class="bi bi-eye"></i></a></td></tr>
    @endforeach
</table>
