<h1>Daftar Wilayah Rujukan Poliklinik</h1>

<p>{{ $data1 }}</p>

@foreach ($daftar as $item)
    <p>{{ $item['id'] }} - {{ $item['name'] }}</p>
@endforeach