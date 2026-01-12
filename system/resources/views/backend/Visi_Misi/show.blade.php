<x-backend>
    <div class="show-wrapper">
        <div class="show-card">

            <!-- Logo HIPMI di kiri -->
            <div class="show-left">
                <img
                    src="{{url('public/frontend/assets/images/logo-hipmi.png')}}"
                    alt="Logo HIPMI"
                    style="max-width:100%; height:auto; display:block; margin:0 auto;"
                >
            </div>

            <!-- Detail Konten -->
            <div class="show-right">

                <div class="show-details">

                    <!-- Status -->
                    <div class="detail-item">
                        <i class="fa fa-tag"></i>
                        <div>
                            <h4>{{ $visi_misi->status }}</h4>
                        </div>
                    </div>

                    <!-- ISI -->
                    <h1 class="show-title">{{ $visi_misi->isi }}</h1>

                    <!-- Tanggal -->
                    <div class="detail-item">
                        <i class="fa fa-calendar"></i>
                        <div>
                            <h4>Di Tambahkan</h4>
                            <p>{{ \Carbon\Carbon::parse($visi_misi->created_at)->format('d M Y') }}</p>
                        </div>
                    </div>

                </div>

                <!-- Tombol kembali -->
                <a href="{{ url('backend/visi_misi') }}" class="show-back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

            </div>
        </div>
    </div>
</x-backend>
