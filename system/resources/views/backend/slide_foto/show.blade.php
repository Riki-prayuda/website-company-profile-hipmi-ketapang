@php use Carbon\Carbon; @endphp
<x-backend>
    <div class="show-wrapper">
        <div class="show-card">
            <!-- Foto / Gambar -->
            <div class="show-left">
                <img src="{{ url('public/', $poto->poto) }}" alt="Foto" class="show-photo">
            </div>

            <!-- Detail Konten -->
            <div class="show-right">
                <div class="detail-item mb-3">
                    <i class="fas fa-image"></i>
                    <div>
                        <h4>Nama</h4>
                        <p>{{ $poto->nama }}</p>
                    </div>
                </div>

                <div class="detail-item mb-3">
                    
                    <div>
                        <h4>Deskripsi</h4>
                        <p>{{ $poto->deskripsi }}</p>
                    </div>
                </div>

               <a href="{{ url('backend/slide_foto') }}" class="show-back-btn">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                
            </div>
        </div>
    </div>
</x-backend>
