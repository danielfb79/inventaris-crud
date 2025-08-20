<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<h3 class="px-4">Add Gedung</h3>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <form class="px-100 py-3" method="POST" action="{{ route('gedung.storeGedung') }}">
            @csrf
            <div class="form-group py-2">
                <label for="">Kode Gedung</label>
                <input class="form-control" type="text" name="kode_gedung" placeholder="Kode Gedung" />
            </div>
            <div class="form-group py-2"><label for="">Nama Gedung</label>
                <input class="form-control" type="text" name="nama_gedung" placeholder="Nama Gedung" />
            </div>
            <div class="form-group py-4">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-check"></i>SAVE</button>
                <button class="btn btn-danger" type="button"><a class="text-decoration-none text-reset" href="{{ route('gedung.index') }}"><i class="fa-solid fa-xmark"></i>CANCEL</a></button>
            </div>
        </form>
    </div>
</body>

</html>