@php use Carbon\Carbon; @endphp
<x-backend>
    <div class="show-wrapper">
        <div class="show-card">
            <!-- Foto / Gambar -->
            <div class="show-left">
                <img src="{{ url('public/', $galeri->poto) }}" alt="Foto" class="show-photo">
            </div>

            <!-- Detail Konten -->
            <div class="show-right">
                <div class="detail-item mb-3">
                    <i class="fas fa-image"></i>
                    <div>
                        <h4>Nama</h4>
                        <p>{{ $galeri->judul_galeri }}</p>
                    </div>
                </div>

                <div class="detail-item mb-3">
                    
                    <div>
                        <h4>Deskripsi</h4>
                        <p>{{ $galeri->deskripsi }}</p>
                    </div>
                </div>

                {{-- tanggal --}}
                <div class="show-details">
                    <div class="detail-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <h4>Tanggal Publish</h4>
                            <p>{{ \Carbon\Carbon::parse($galeri->tanggal_publish)->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>

                    <a href="{{ url('backend/galeri') }}" class="show-back-btn">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-backend>
