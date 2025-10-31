<body>
    @include('layouts.header')

    <div style="
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 45vh;
        padding-top: 10px;
    ">
        <div class="form-box" 
             style="
                background-color: #00d0ff;
                padding: 20px 30px;
                border-radius: 20px;
                box-shadow: 10px 10px 10px rgba(0, 0, 0, 0.2);
                width: 90%;
                max-width: 800px;
                margin: 0 auto; 
             ">

            <h2 class="mb-4 fw-bold text-center" style="color: #000;">Daftar Aktivitas</h2>

            <div class="text-end mb-3" style= "margin-bottom: 25px;">
                <a href="{{ route('aktivitas.create') }}" 
                   class="btn btn-dark fw-semibold"
                   style="border-radius: 10px;">+ Tambah Aktivitas</a>
            </div>

            <div style="display: flex; justify-content: center;">
                <table class="table table-bordered text-center align-middle" 
                       style="
                            background: #fff;
                            border-collapse: collapse;
                            overflow: hidden;
                            width: 100%;
                            max-width: 750px; " 
                            border="1">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td>{{ $item->nama_aktivitas }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
                            <td>
                                @if($item->status)
                                    <span 
                                    class="badge bg-success" 
                                    style="padding: 6px 12px; border-radius: 10px;">Selesai</span>
                                @else
                                    <span 
                                    class="badge bg-danger" 
                                    style="padding: 6px 12px; border-radius: 10px;">Belum Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('aktivitas.show', 
                                $item->id) }}" class="btn btn-info btn-sm">Lihat</a>
                                <a href="{{ route('aktivitas.edit', $item->id) }}" 
                                class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('aktivitas.destroy', $item->id) }}" 
                                method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                    type="submit" 
                                    class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-muted">Belum ada aktivitas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
