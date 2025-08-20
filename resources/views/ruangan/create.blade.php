<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<h3 class="px-4">Add Ruangan</h3>

<body>
    <div class="container">
        <form class="px-4 py-3" method="POST" action="{{ route('ruangan.storeRuangan') }}">
            @csrf
            <div class="form-group py-2">
                <label for="">Kode Ruangan</label>
                <input class="form-control" type="text" name="kode_ruangan" placeholder="Kode Ruangan" />
            </div>
            <div class="form-group py-2">
                <label for="">Nama Ruangan</label>
                <input class="form-control" type="text" name="nama_ruangan" placeholder="Nama Ruangan" />
            </div>
            <!-- <div class="form-group py-2">
                <label for="">Gedung</label>
                <select class="btn btn-secondary dropdown-toggle" name="id_gedung" id="">
                    @foreach ($data_gedung as $gedung)
                        <option value="{{ $gedung->id_gedung }}">{{ $gedung->nama_gedung }}</option>
                    @endforeach
                </select>
            </div> -->

            <div class="form-group col-md-4">
                <label for="">Nama Gedung</label>
                <select id="" class="form-control" name="id_gedung">
                    @foreach ($data_gedung as $gedung)
                        <option value="{{ $gedung->id_gedung }}">{{ $gedung->nama_gedung }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group py-4">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i>SAVE</button>
                <button type="button" class="btn btn-danger"><a class="text-decoration-none text-reset" href="{{ route('ruangan.index') }}"><i class="fa-solid fa-xmark"></i>CANCEL</a></button>
            </div>
        </form>
    </div>
</body>

</html>