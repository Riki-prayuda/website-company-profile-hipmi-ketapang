<x-backend>
    <div class="show-wrapper">
        <div class="show-card">
            <!-- Foto / Gambar -->
            <div class="show-left">
                <img src="{{ url('public/',$berita->poto) }}" alt="Foto Berita" class="show-photo">
            </div>

            <!-- Detail Konten -->
            <div class="show-right">
                <h1 class="show-title">{{ $berita->judul_berita }}</h1>
                <p class="show-desc">{{ $berita->isi_berita }}</p>
            {{-- tanggal --}}
                <div class="show-details">
                        <div class="detail-item">
                            <i class="far fa-calendar-alt"></i>
                            <div>
                                <h4>Tanggal Publish</h4>
                                <p>{{{$berita->tanggal_publish}}}</p>
                            </div>
                        </div>
            {{-- penulis --}}
                <div class="show-details">
                        <div class="detail-item">
                            <i class="fas fa-feather-alt"></i>
                            <div>
                                <h4>penulis</h4>
                                <p>{{{$berita->penulis}}}</p>
                            </div>
                        </div>
                 
                </div>

                <a href="{{ url('backend/berita') }}" class="show-back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</x-backend>
