<body>
    @include('layouts.header')

    <div style="display: flex; 
        justify-content: center; 
        align-items: flex-start; 
        min-height: 75vh; 
        padding-top: 10px;">
        <div 
        class="form-box" 
        style="background-color: #00d0ff; 
            padding: 20px 30px; 
            border-radius: 20px; 
            box-shadow: 10px 10px 10px rgba(0, 0, 0, 0.2); 
            width: 350px;">
            <h2 class="mb-4 fw-bold text-center" 
            style="color: #000;">Detail Aktivitas</h2>

            <p><strong>Nama Aktivitas:</strong> {{ $aktivitas->nama_aktivitas }}</p>
            <p><strong>Deskripsi:</strong> {{ $aktivitas->deskripsi }}</p>
            <p><strong>Tanggal:</strong> {{ date('d-m-Y', strtotime($aktivitas->tanggal)) }}</p>
            <p><strong>Status:</strong> {{ $aktivitas->status ? 'Selesai' : 'Belum Selesai' }}</p>

            <a href="{{ route('aktivitas') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </div>
    </div>

    @include('layouts.footer')
</body>
