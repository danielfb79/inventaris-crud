<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <form method="POST" action="{{ route('ruangan.update', $ruangan->id_ruangan) }}" >
            @csrf
            @method("PUT")
            <label for="">Kode Ruangan</label>
            <input type="text" name="kode_ruangan" placeholder="Kode Ruangan" value="{{ $ruangan->kode_ruangan }}" />
            <label for="">Nama Ruangan</label>
            <input type="text" name="nama_ruangan" placeholder="Nama Ruangan" value="{{ $ruangan->nama_ruangan }}" />
            <select name="id_gedung" id="">
                @foreach ( $data_gedung as $gedung )
                    <option value="{{ $gedung->id_gedung }}">{{ $gedung->nama_gedung }}</option>
                @endforeach
            </select>
            <button type="submit">EDIT</button>
            <button><a href="{{ route('ruangan.index') }}">CANCEL</a></button>
        </form>
    </div>
</body>
</html>