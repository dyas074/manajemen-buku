@include('layout.header')
    <h3>KATEGORI</h3>
    <a href="{{ route('kategori.create') }}" class="tombol">TAMBAH</a>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($allKategori as $key => $r)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $r->nama_kategori }}</td>
                <td>
                    <form action="{{ route('kategori.destroy', $r->id) }}" method="POST" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <a href="{{ route('kategori.show', $r->id) }}" class="tombol">Detail</a>
                        <a href="{{ route('kategori.edit', $r->id) }}" class="tombol">Edit</a>
                        <button type="submit" class="tombol" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
              
                    </from>
                </td>
            </tr>                      
            @endforeach
        </tbody>
    </table>
@include('layout.footer')