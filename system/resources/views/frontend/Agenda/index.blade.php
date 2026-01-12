    <x-frontend>
        <!--=== page-title-section start ===-->
        <section class="title-hero-bg blog-cover-bg"
            style="background:url('{{ url('public/frontend/assets/images/background/background-4.jpg') }}')center center / cover no-repeat;"
            data-stellar-background-ratio="0.2">
            <div class="container">
                <div class="page-title text-center">
                    <h1>AGENDA KEGIATAN</h1>
                    <h4 class="text-uppercase mt-30 white-color">Semua Kegiatan Kami</h4>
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
                            @foreach ($agenda as $item)
                                <div class="col-md-6 col-sm-6 mb-4">
                                    <div class="page-berita-post"
                                        style="object-fit: cover; position: static; width: 100%; height: 400px;">
                                        <div class="page-berita-img">
                                            <img src="{{ url("public/$item->poto") }}" alt="{{ $item->judul_agenda }}"
                                                style="object-fit: cover; position: static; width: 100%; height: 100%;">

                                        </div>

                                        <div class="page-berita-info-bottom">
                                            <h3>{{ Str::upper(Str::limit($item->judul_agenda, 45, '...')) }}</h3>

                                            <h6>
                                                <span class="fa fa-calendar"> </span>
                                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat(' j F Y') }}
                                            </h6>


                                            <h6 class="jam-agenda">
                                                <i class="fa fa-clock-o"> </i> Dimulai Jam
                                                {{ \Carbon\Carbon::parse($item->jam_dimulai)->format('H:i') }} Sampai
                                                {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                            </h6>

                                            <p>
                                                <i class="fa fa-map-marker"> </i>
                                                {{ Str::limit($item->lokasi, 45, '...') }}
                                            </p>


                                            <a class="page-berita-readmore"
                                                href="{{ url('agenda/detail', $item->id) }}">SELENGKAPNYA</a>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="clearfix mt-4">
                            {{ $agenda->links('pagination::bootstrap-4') }}
                        </div>
                    </div>

                    <!--=== Sidebar Kanan ===-->
                    <div class="col-md-4 right-col-rv">
                        <div class="widget sidebar_widget">
                            <form class="search-form" method="get" action="{{ url('agenda') }}">
                                <input type="text" name="q" class="form-control search-field" id="search"
                                    placeholder="Cari agenda..." value="{{ request('q') }}">
                                <button type="submit" class="fa fa-search search-submit"></button>
                            </form>
                        </div>

                        <div class="widget widget_about">
                            <h4 class="widget-title">Catatan Kegiatan</h4>
                            <p>
                                HIPMI Ketapang terus berupaya menghadirkan berbagai kegiatan yang mendorong kolaborasi,
                                pengembangan diri, dan semangat kewirausahaan bagi pengusaha muda di daerah.
                                Melalui agenda-agenda ini, kami memperkuat jejaring dan menumbuhkan semangat untuk
                                tumbuh
                                bersama.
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
