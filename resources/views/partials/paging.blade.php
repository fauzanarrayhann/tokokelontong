<div class="kaki-tabel tanpa-cetak">
    <span>Menampilkan {{ $data->firstItem() ?? 0 }} - {{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} {{ $satuan ?? 'Data' }}</span>
    {{ $data->links('pagination.ringkas') }}
</div>
