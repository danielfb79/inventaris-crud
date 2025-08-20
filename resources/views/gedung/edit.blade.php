<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <form method="PUT" action="{{ route('gedung.update') }}" >
            @csrf
            <label for="">Kode Gedung</label>
            <input type="text" name="kode_gedung" placeholder="Kode Gedung" value="{{ $gedung->kode_gedung }}" />
            <label for="">Nama Gedung</label>
            <input type="text" name="nama_gedung" placeholder="Nama Gedung" value="{{ $gedung->nama_gedung }}" />
            <button type="submit">EDIT</button>
            <button type="button">CANCEL</button>
        </form>
    </div>
</body>
</html>