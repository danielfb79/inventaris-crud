<form action="{{ url('gedung') }}" method="POST">
    @csrf
    <input type="text" name="kode_gedung" placeholder="Kode" required>
    <input type="text" name="nama_gedung" placeholder="Nama" required>
    <button type="submit">Create Product</button>
</form>