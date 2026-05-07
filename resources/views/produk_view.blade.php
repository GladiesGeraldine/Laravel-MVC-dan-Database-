<h1>Daftar Produk</h1>
@foreach($data as $p)
    <p>{{ $p->nama }} - Rp{{ $p->harga }}</p>
@endforeach

@if($data->isEmpty())
    <p>Belum ada produk. Silahkan isi manual di database!</p>
@endif