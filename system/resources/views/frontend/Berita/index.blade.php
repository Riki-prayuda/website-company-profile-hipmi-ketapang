<x-frontend>
    <!--=== page-title-section start ===-->
    <section class="title-hero-bg blog-cover-bg"
        style="background:url('{{ url('public/frontend/assets/images/background/background-3.jpg') }}')center center / cover no-repeat;"
        data-stellar-background-ratio="0.2">
        <div class="container">
            <div class="page-title text-center">
                <h1>BERITA</h1>
                <h4 class="text-uppercase mt-30 white-color">Jelajahi Berita Terbaru</h4>
            </div>
        </div>
    </section>
    <!--=== page-title-section end ===-->

    <!--=== Berita Start ======-->
    <section class="page-berita-section">
        <div class="container">
            <div class="row">
                <!--=== Kolom Kiri: Daftar Berita ===-->
                <div class="col-md-8">
                    <div class="row">
                        @foreach ($berita as $item)
                            <div class="col-md-6 col-sm-6 mb-4">
                                <div class="page-berita-post"  style="object-fit: cover; position: static; width: 100%; height: 400px;">
                                    <div class="page-berita-img">
                                        <img src="{{ url("public/$item->poto") }}" alt="{{ $item->judul_berita }}"  style="object-fit: cover; position: static; width: 100%; height: 100%;">
                                        
                                    </div>

                                    <div class="page-berita-info-bottom">
                                        <h3>{{ Str::upper(Str::limit($item->judul_berita, 45, '...')) }}</h3>
                                        <h6>{{ $item->tanggal_publish }}</h6>
                                        <p>{{ Str::limit($item->isi_berita, 120, '...') }}</p>
                                        <a class="page-berita-readmore" href="{{ url('berita/detail', $item->id) }}">SELENGKAPNYA</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="clearfix mt-4">
                        {{ $berita->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                <!--=== Sidebar Kanan ===-->
                <div class="col-md-4 right-col-rv">
                    <div class="widget sidebar_widget">
                        <form class="search-form" method="get" action="{{ url('berita') }}">
                            <input type="text" name="q" class="form-control search-field" id="search"
                                placeholder="Cari berita..." value="{{ request('q') }}">
                            <button type="submit" class="fa fa-search search-submit"></button>
                        </form>
                    </div>

                    <div class="widget widget_about">
                        <h4 class="widget-title">Catatan Redaksi</h4>
                        <p>
                            HIPMI Ketapang berkomitmen menyajikan informasi terkini seputar kegiatan,
                            inspirasi wirausaha, serta perkembangan dunia bisnis muda di Ketapang.
                            Kami percaya bahwa berbagi cerita dan pengalaman dapat menumbuhkan semangat
                            kewirausahaan di kalangan generasi muda.
                        </p>
                    </div>

                    <div class="widget sidebar_widget widget_tag_cloud">
                        <h4 class="widget-title">Bergabung Bersama Hipmi</h4>
                        <div class="post-tags">
                            <a href="{{ url('/kontak') }}">Bergabung</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=== Berita End ======-->

    <!--=== GO TO TOP  ===-->
    <a href="#" id="back-to-top" title="Back to top">&uarr;</a>
</x-frontend>
