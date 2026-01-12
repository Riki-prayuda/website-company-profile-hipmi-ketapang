<x-backend>
    <div class="show-wrapper">
        <div class="show-card">
            <!-- Foto / Gambar -->
            <div class="show-left">
                <img src="{{ url('public/' . $agenda->poto) }}" alt="Foto" class="show-photo">
            </div>

            <!-- Detail Konten -->
            <div class="show-right">
                <h1 class="show-title">{{ $agenda->judul_agenda}}</h1>
                <p class="show-desc">{{ $agenda->deskripsi}}</p>

                <div class="show-details">
                    <div class="detail-item">
                        <i class="far fa-calendar-alt"></i>
                        <div>
                            <h4>Tanggal</h4>
                            <p>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d M Y') }}</p>
                        </div>
                    </div>



                    <div class="detail-item">
                        <i class="far fa-clock"></i>
                        <div>
                            <h4>Waktu</h4>
                            <p>{{ $agenda->jam_dimulai }} - {{ $agenda->jam_selesai }}</p>
                        </div>
                    </div>



                    <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Lokasi</h4>
                            <p>{{ $agenda->lokasi }}</p>
                        </div>
                    </div>
                    <a href="{{ url()->previous() }}" class="show-back-btn">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-backend>
