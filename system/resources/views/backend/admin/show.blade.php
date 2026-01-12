<x-backend>
    <div class="show-wrapper">
        <div class="show-card">
            <!-- Foto / Gambar -->
            <div class="show-left">
                <i class="fas fa-user-tie fa-10x"></i>
            </div>

            <!-- Detail Konten -->
            <div class="show-right">
                <h1 class="show-title">{{ $admin->nama_admin }}</h1>
            {{-- username --}}
                <div class="show-details">
                        <div class="detail-item">
                            <i class="fas fa-network-wired"></i>
                            <div>
                                <h4>Username</h4>
                                <p>{{{$admin->username}}}</p>
                            </div>
                        </div>
                        {{-- email --}}
                        <div class="detail-item">
                            <i class="fa fa-envelope"></i>
                            <div>
                                <h4>email</h4>
                                <p>{{{$admin->email}}}</p>
                            </div>
                        </div>
                        {{-- username --}}
                        <div class="detail-item">
                            <i class="fa fa-calendar"></i>
                            <div>
                                <h4>Di Tambahkan</h4>
                                <p>{{ \Carbon\Carbon::parse($admin->created_at)->format('d M Y') }}</p>
                            </div>
                        </div>
                <a href="{{ url('backend/data_admin') }}" class="show-back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
</x-backend>
