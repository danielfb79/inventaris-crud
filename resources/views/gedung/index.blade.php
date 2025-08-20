<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<h3>Gedung</h3>
<a href="{{ route('gedung.create') }}" class="btn btn-primary"><i class="fa-solid fa-circle-plus"></i>Add</a>
<a href="{{ route('ruangan.index') }}" class="btn btn-primary"><i class="fa-solid fa-door-open"></i>Setup Ruangan</a></table>
<table class="table table-bordered">
    <thead>
        <tr>
            <th scope="col">No.</th>
            <th scope="col">Nama Gedung</th>
            <th scope="col">Kode Gedung</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gedung as $key => $r)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $r->kode_gedung }}</td>
                <td>{{ $r->nama_gedung }}</td>
                <td>
                    <form action="{{ route('gedung.destroy', $r->id_gedung) }}" method="POST">
                        <a class="btn btn-warning" href="{{ route('gedung.edit', $r->id_gedung) }}" class="tombol"><i class="fa-solid fa-pen-to-square"></i>Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i>Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<!--bootstrap table-->
<!-- <table class="table table-bordered">
    <thead>
        <tr>
            <th scope="col">No.</th>
            <th scope="col">Kode Ruangan</th>
            <th scope="col">Nama Ruangan</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
</table> -->
<div class="footer">&copy; 2025 Dan</div>
</div>
</body>

</html>