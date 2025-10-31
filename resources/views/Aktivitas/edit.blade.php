<body>
    @include('layouts.header')

    <div style="
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 75vh;
        padding-top: 10px;
    ">
        <div class="form-box" 
             style="
                background-color: #00d0ff;
                padding: 20px 30px;
                border-radius: 20px;
                box-shadow: 10px 10px 10px rgba(0, 0, 0, 0.2);
                width: 350px;
             ">

            <h2 class="mb-4 fw-bold text-center" style="color: #000;">Edit Aktivitas</h2>

            <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group" style="margin-bottom: 12px;">
                    <label for="nama_aktivitas" 
                           class="form-label fw-semibold" 
                           style="display: block; margin-bottom: 6px;">Nama Aktivitas</label>
                    <input type="text" 
                           id="nama_aktivitas"
                           name="nama_aktivitas" 
                           value="{{ $aktivitas->nama_aktivitas }}" 
                           placeholder="Masukkan nama aktivitas"
                           required
                           style="width: 100%; 
                           padding: 8px; 
                           border-radius: 10px; 
                           border: 1px solid #000000ff;">
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label for="deskripsi" 
                           class="form-label fw-semibold" 
                           style="display: block; margin-bottom: 6px;">Deskripsi</label>
                    <textarea id="deskripsi"
                              name="deskripsi" 
                              rows="3"
                              placeholder="Tulis deskripsi aktivitas..."
                              required
                              style="width: 100%; 
                              padding: 8px; 
                              border-radius: 10px; 
                              border: 1px solid #000000ff; 
                              resize: none;">{{ $aktivitas->deskripsi }}</textarea>
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label for="tanggal" 
                           class="form-label fw-semibold" 
                           style="display: block; margin-bottom: 6px;">Tanggal</label>
                    <input type="date" 
                           id="tanggal"
                           name="tanggal" 
                           value="{{ $aktivitas->tanggal }}" 
                           required
                           style="width: 100%; 
                           padding: 8px; 
                           border-radius: 10px; 
                           border: 1px solid #000000ff;">
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label for="status" 
                           class="form-label fw-semibold" 
                           style="display: block; margin-bottom: 6px;">Status</label>
                    <select name="status" id="status" 
                            style="width: 100%; 
                            padding: 8px; 
                            border-radius: 10px; 
                            border: 1px solid #000000ff;">
                        <option value="0" {{ $aktivitas->status == 0 ? 'selected' : '' }}
                        >Belum Selesai</option>
                        <option value="1" {{ $aktivitas->status == 1 ? 'selected' : '' }}
                        >Selesai</option>
                    </select>
                </div>

                <button type="submit" 
                        class="btn btn-primary w-100 fw-semibold" 
                        style="border-radius: 10px; 
                        padding: 10px; 
                        background-color: #000; 
                        color: #fff; border: none;">
                    Update
                </button>

                <a href="{{ route('aktivitas') }}" 
                   class="btn btn-secondary w-100 mt-2 fw-semibold" 
                   style="border-radius: 10px; 
                   padding: 10px; 
                   background-color: #333; 
                   color: #fff; 
                   text-decoration: none; 
                   display: inline-block; 
                   text-align: center;"
                   >Kembali</a>
            </form>
        </div>
    </div>

    @include('layouts.footer')
</body>
