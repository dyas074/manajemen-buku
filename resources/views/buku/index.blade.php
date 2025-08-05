@include('layout.header')

<h3>BUKU</h3>

<!-- Form Pencarian -->
<form action="{{ route('buku.index') }}" method="GET" style="margin-bottom: 20px;">
    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari buku..."
        style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
    >
    <button type="submit" class="tombol">Cari</button>
</form>

<a href="{{ route('buku.create') }}" class="tombol">TAMBAH</a>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Tahun</th>
            <th>Penerbit</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($allBuku as $key => $r)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $r->judul }}</td>
            <td>{{ $r->pengarang }}</td>
            <td>{{ $r->tahun_terbit }}</td>
            <td>{{ $r->penerbit->nama_penerbit }}</td>
            <td>{{ $r->kategori->nama_kategori }}</td>
            <td>
                <form action="{{ route('buku.destroy', $r->id) }}" method="POST" style="display: inline">
                    @csrf
                    @method('DELETE')
                    <a href="{{ route('buku.show', $r->id) }}" class="tombol">Detail</a>
                    <a href="{{ route('buku.edit', $r->id) }}" class="tombol">Edit</a>
                    <button type="submit" class="tombol" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align: center;">Data tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

@include('layout.footer')
