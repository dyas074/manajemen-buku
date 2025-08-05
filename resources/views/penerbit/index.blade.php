@include('layout.header')
    <h3>PENERBIT</h3>
    <a href="{{ route('penerbit.create') }}" class="tombol">TAMBAH</a>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Penerbit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($allPenerbit as $key => $r)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $r->nama_penerbit }}</td>
                <td>
                    <form action="{{ route('penerbit.destroy', $r->id) }}" method="POST" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <a href="{{ route('penerbit.show', $r->id) }}" class="tombol">Detail</a>
                        <a href="{{ route('penerbit.edit', $r->id) }}" class="tombol">Edit</a>
                        <button type="submit" class="tombol" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </from>
                </td>
            </tr>                      
            @endforeach
        </tbody>
    </table>
@include('layout.footer')