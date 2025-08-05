@include('layout.header')

<h3>Buat Buku</h3>
<form action="{{ route('buku.store') }}" method="POST">

<form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="form-group">
        <label for="judul">Judul Buku:</label>
        <input type="text" name="judul" id="judul" placeholder="Masukan judul buku">
    </div>

    <div class="form-group">
        <label for="pengarang">Pengarang:</label>
        <input type="text" name="pengarang" id="pengarang" placeholder="Masukan judul pengarang">
    </div>

    <div class="form-group">
        <label for="tahun_terbit">Tahun Terbit:</label>
        <input type="text" name="tahun_terbit" id="tahun_terbit" placeholder="Masukan tahun terbit">
    </div>

    <div class="form-group">
        <label for="penerbit_id">Penerbit:</label>
        <select name="penerbit_id" id="penerbit_id">
            @foreach($penerbit as $p)
                <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="kategori_id">Kategori:</label>
        <select name="kategori_id" id="kategori_id">
            @foreach($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="tombol">Submit</button>
</form>

@include('layout.footer')
