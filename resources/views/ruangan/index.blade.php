<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<h3>Ruangan</h3>
<!--bootstrap button-->
<a class="btn btn-primary" href="{{ route('ruangan.create') }}"><i class="fa-solid fa-circle-plus"></i>Add</a>

<a class="btn btn-primary" href="{{ route('gedung.index') }}"><i class="fa-solid fa-building"></i>Setup Gedung</a>
<!-- <button type="button" class="btn btn-primary">Primary</button> -->
<!--Apa beda <button> dengan <a>?-->
<!--bootstrap table-->
<table class="table table-bordered px-2 py-5">
    <thead>
        <tr>
            <th scope="col" class="w-20 px-1">No.</th>
            <th scope="col">Kode Ruangan</th>
            <th scope="col">Nama Ruangan</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($allRuangan as $key => $r)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $r->kode_ruangan }}</td>
                <td>{{ $r->nama_ruangan }}</td>
                <td>
                    <form action="{{ route('ruangan.destroy', $r->id_ruangan) }}" method="POST">
                        <a class="btn btn-warning" href="{{ route('ruangan.detailEdit', $r->id_ruangan) }}"
                            class="tombol"><i class="fa-solid fa-pen-to-square"></i>Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i>Delete</button>
                    </form>
                </td>
            </tr>

        @endforeach
    </tbody>
</table>
<div class="footer">&copy; 2025 Dan</div>
</div>
</body>

</html>