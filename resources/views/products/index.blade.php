@foreach($products as $product)
    <div>
        <h3>{{ $product->nama_gedung }}</h3>
        <h3>{{ $product->kode_gedung }}</h3>
        <a href="{{ url('products/'.$product->id.'/edit') }}">Edit</a>
        <form action="{{ url(path: 'products/'.$product->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </div>
@endforeach