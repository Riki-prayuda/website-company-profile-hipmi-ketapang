<x-frontend>
    <div class="slider-bg flexslider">
        <ul class="slides">
            <!--=== SLIDE 1 ===-->
            @foreach ($poto as $item)
                <li>
                    <div class="slide-img"
                        style="background:url({{ url("public/$item->poto") }}) center center / cover scroll no-repeat;"
                        data-stellar-background-ratio="0.2"></div>
                    <div class="hero-text-wrap">
                        <div class="hero-text white-color">
                            <div class="container text-center">
                                <h2 class="white-color text-uppercase font-400 letter-spacing-5"></h2>
                                <h1 class="white-color text-uppercase font-700">{{ $item->deskripsi }}</h1>
                                <h3 class="white-color font-500">{{ $item->nama }}</h3>
                                @if ($loop->first)
                                    <p class="text-center mt-30"><a class="btn btn-white btn-circle btn-animate" href="{{ url('/kontak') }}"><span>
                                                BERGABUNG <i class="mdi mdi-arrow-right"></i></span></a> </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
    </section>
    <!--=== Flex Slider End ===-->

    <!--=== Who We Are Start ===-->
    <section class="first-ico-box">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 section-heading">
                    <h2 class="text-uppercase wow fadeTop" data-wow-delay="0.1s">SEKILAS TENTANG KAMI</h2>
                    <h4 class="text-uppercase source-font wow fadeTop" data-wow-delay="0.2s">- HIPMI KETAPANG -</h4>
                    <div class="mt-30 wow fadeTop" data-wow-delay="0.3s">
                        <p>
                            HIPMI Ketapang adalah Badan Pengurus Cabang (BPC) Himpunan Pengusaha Muda Indonesia di
                            Kabupaten
                            Ketapang. Organisasi ini merupakan wadah bagi pengusaha muda di daerah tersebut untuk
                            meningkatkan
                            kualitas, berjejaring, dan berkolaborasi demi kemajuan ekonomi daerah dan nasional.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row mt-50">
                <!-- STRATEGI -->
                <div class="col-md-4 feature-box text-center wow fadeTop" data-wow-delay="0.1s">
                    <i class="mdi mdi-target font-50px dark-icon"></i>
                    <h4 class="text-uppercase">STRATEGI</h4>
                    <p>
                        Meningkatkan kualitas dan daya saing pengusaha muda melalui perencanaan yang matang,
                        pelatihan terarah, serta pengembangan keterampilan bisnis yang berkelanjutan.
                        HIPMI berkomitmen menciptakan ekosistem yang solid untuk memperkuat jaringan antar pelaku usaha,
                        mendorong kolaborasi lintas sektor, dan memperluas akses pasar hingga ke tingkat nasional dan
                        global.
                    </p>
                </div>

                <!-- KREATIVITAS -->
                <div class="col-md-4 feature-box text-center wow fadeTop" data-wow-delay="0.2s">
                    <i class="mdi mdi-lightbulb-on-outline font-50px dark-icon"></i>
                    <h4 class="text-uppercase">KREATIVITAS</h4>
                    <p>
                        Mendorong lahirnya generasi pengusaha muda yang inovatif, berani berpikir di luar batas,
                        dan mampu menciptakan solusi kreatif bagi tantangan ekonomi masa kini.
                        HIPMI menjadi wadah bagi ide-ide segar yang diwujudkan melalui berbagai program,
                        seperti inkubasi bisnis, pelatihan inovasi digital, serta kompetisi kewirausahaan yang membangun
                        semangat berkreasi.
                    </p>
                </div>

                <!-- PRODUKTIVITAS -->
                <!-- PRODUKTIVITAS -->
                <div class="col-md-4 feature-box text-center wow fadeTop" data-wow-delay="0.3s">
                    <i class="mdi mdi-chart-line font-50px dark-icon"></i>
                    <h4 class="text-uppercase">PRODUKTIVITAS</h4>
                    <p>
                        Meningkatkan efektivitas dan hasil nyata melalui kegiatan yang bernilai tambah bagi anggota
                        maupun masyarakat luas. HIPMI secara konsisten menyelenggarakan berbagai program,
                        mulai dari pelatihan kewirausahaan, forum bisnis, hingga kegiatan sosial seperti berbagi
                        inspirasi di career expo,
                        buka puasa bersama, dan pelantikan kepengurusan baru, yang semuanya bertujuan memperkuat
                        semangat produktif dan kolaboratif.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!--=== Who We Are End ===-->

    <!--=== Portfolio Start ===-->
    <section class="pt-0 pb-0">
        <div class="container-fluid">
            <div class="row">
                <div class="portfolio-container text-center">
                    <div class="col-sm-8 section-heading">
                        <h2 class="text-uppercase wow fadeTop" data-wow-delay="0.1s">Galeri</h2>
                        <h4 class="text-uppercase source-font wow fadeTop" data-wow-delay="0.2s">- HIPMI KETAPANG -</h4>
                    </div>

                    <ul id="portfolio-grid" class="three-column hover-two">
                        @foreach ($galeri as $item)
                            <li class="portfolio-item wow fadeIn" data-wow-delay="0.1s"
                                data-groups='["all","{{ $item->kategori ?? 'all' }}"]'>
                                <div class="portfolio">
                                    <a href="{{ url('public/' . $item->poto) }}" data-lightbox="galeri"
                                        class="portfolio-link">
                                        <img src="{{ url('public/' . $item->poto) }}" alt="{{ $item->judul_galeri }}">
                                        <div class="portfolio-description">
                                            <h3>{{ $item->judul_galeri }}</h3>
                                            <p>{{ Str::limit($item->deskripsi, 50, '...') }}</p>
                                        </div>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                </div>
            </div>
        </div>
    </section>

    <!--=== Portfolio End ===-->

        

    <!--=== TEAM Start ===-->
    <section class="white-bg">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 section-heading">
                    <h2 class="text-uppercase wow fadeTop" data-wow-delay="0.1s">Struktur Organisasi</h2>
                    <h4 class="text-uppercase source-font wow fadeTop" data-wow-delay="0.2s">- HIPMI Ketapang -</h4>
                </div>
            </div>
            <div class="row mt-50">
                @foreach ($struktur as $item)
                    <div class="col-md-3 col-sm-6 col-xs-12 wow fadeTop" data-wow-delay="0.3s">
                        
                        <div class="team-member-container gallery-image-hover">
                            <img src="{{ url("public/$item->poto") }}" class="img-responsive" alt="team-01">
                            <div class="member-caption">
                                <div class="member-description text-center">
                                    <div class="member-description-wrap">
                                        <h4 class="member-title">{{ $item->nama }}</h4>
                                        <p class="member-subtitle">{{ $item->jabatan }}</p>
                                        <p class="member-subtitle">{{ $item->deskripsi }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                            
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!--=== Our Team End ===-->

    <!--=== Testimonails Start ===-->

    <!--=== Testimonails End ===-->

    <!--=== BERITA Start ===-->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-sm-8 section-heading">
                    <h2 class="text-uppercase wow fadeTop" data-wow-delay="0.1s">Berita</h2>
                    <h4 class="text-uppercase source-font wow fadeTop" data-wow-delay="0.2s">- Berita Terbaru -</h4>
                </div>
            </div>
            <div class="row mt-50">
                <div class="col-md-12 remove-padding">
                    <div class="owl-carousel blog-slider">
                        @foreach ($berita as $item)
                            <div class="item">
                                <div class="post">
                                    <div class="post-img">
                                        <img src="{{ url("public/$item->poto") }}" alt="{{ $item->judul_berita }}">
                                    </div>
                                    <div class="post-info">
                                        <h3><a
                                                href="{{ url('/berita') }}">{{ Str::limit($item->judul_berita, 50, '...') }}</a>
                                        </h3>
                                        <h6>{{ $item->tanggal_publish }}</h6>
                                        <p>{{ Str::limit($item->isi_berita, 70, '...') }}</p>
                                        <a class="readmore"
                                            href="{{ url('berita/detail', $item->id) }}">Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>


                </div>
            </div>
        </div>
    </section>

</x-frontend>
