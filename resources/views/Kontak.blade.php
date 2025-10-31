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
                padding: 5px 30px;
                border-radius: 20px;
                box-shadow: 10px 10px 10px rgba(0, 0, 0, 0.2);
                width: 300px;
                text-align: left; 
             ">

            <h2 class="mb-4 fw-bold text-center" style="color: #000; text-align: center;">Form Kontak</h2>

            <form action="{{ route('kontak.kirim') }}" method="POST">
                @csrf

                <div class="form-group" style="margin-bottom: 10px;">
                    <label 
                    for="nama" 
                    class="form-label fw-semibold" 
                    style="display: block; margin-bottom: 6px;">Nama</label>
                    <input type="text" 
                           class="form-control" 
                           id="nama" 
                           name="nama" 
                           placeholder="Masukkan nama lengkap" 
                           required
                           style="width: 100%; padding: 5px; border-radius: 10px; border: 1px solid #000000ff;">
                </div>

                <div class="form-group" style="margin-bottom: 10px;">
                    <label  for="email" 
                            class="form-label fw-semibold" 
                            style="display: block; margin-bottom: 6px;">Email</label>
                    <input  type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            placeholder="Masukkan email aktif" 
                            required
                            style="width: 100%; 
                            padding: 5px; 
                            border-radius: 10px; 
                            border: 1px solid #000000ff;">
                </div>

                <div    class="form-group"
                        style="margin-bottom: 10px;">
                    <label  for="no_hp" 
                            class="form-label fw-semibold" 
                            style="display: block; margin-bottom: 6px;">No. HP</label>
                    <input type="text" 
                           class="form-control" 
                           id="no_hp" 
                           name="no_hp" 
                           placeholder="Masukkan nomor HP" 
                           required
                           style="width: 100%; 
                           padding: 5px; 
                           border-radius: 10px; 
                           border: 1px solid #000000ff;">
                </div>

                <div class="form-group" style="margin-bottom: 10px;">
                    <label  for="pesan" 
                            class="form-label fw-semibold" 
                            style="display: block; margin-bottom: 6px;">Pesan</label>
                    <textarea class="form-control" 
                              id="pesan" 
                              name="pesan" 
                              rows="3" 
                              placeholder="Tulis pesan kamu di sini..." 
                              required
                              style="width: 100%; 
                              padding: 5px; 
                              border-radius: 10px; 
                              border: 1px solid #000000ff; 
                              resize: none;"></textarea>
                </div>

                <button type="submit" 
                        class="btn btn-primary w-100 fw-semibold" 
                        style="border-radius: 10px; padding: 10px;">
                    Kirim
                </button>
            </form>
        </div>
    </div>

    @include('layouts.footer')
</body>
