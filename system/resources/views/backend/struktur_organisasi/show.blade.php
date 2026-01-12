<x-backend>
    <div class="show-wrapper">
        <div class="show-card">
            <!-- Foto / Gambar -->
            <div class="show-left">
                <img src="{{ url('public/',$organisasi->poto) }}" alt="Foto" class="show-photo">
            </div>

            <!-- Detail Konten -->
            <div class="show-right">
                <h1 class="show-title">{{ $organisasi->nama }}</h1>
                <p class="show-desc">{{ $organisasi->deskripsi }}</p>
            {{-- tanggal --}}
                <div class="show-details">
                        <div class="detail-item">
                            <i class="fas fa-tags"></i>
                            <div>
                                <h4>Jabatan</h4>
                                <p>{{{$organisasi->jabatan}}}</p>
                            </div>
                        </div>
            {{-- penulis --}}


                <a href="{{ url('backend/struktur_organisasi') }}" class="show-back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
</x-backend>
