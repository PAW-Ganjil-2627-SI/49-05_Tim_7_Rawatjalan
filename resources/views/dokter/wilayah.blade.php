<h1>Daftar Wilayah dokter</h1>
<p>{{ $daftarWilayah }}</p>

@foreach ($data as $item)
    <p>{{ $item['id'] }} - {{ $item['name'] }}</p>
@endforeach
