<x-frontend>
    <!--=== page-title-section start ===-->
    <section class="title-hero-bg portfolio-cover-bg"
        style="background:url('{{ url('public/frontend/assets/images/background/background-5.jpg') }}')center center / cover no-repeat;"
        data-stellar-background-ratio="0.2">
        <div class="container">
            <div class="page-title text-center">
                <h1>Galeri</h1>
                <h4 class="text-uppercase mt-30 white-color">Dokumentasi</h4>
            </div>
        </div>
    </section>
    <!--=== page-title-section end ===-->

    <!--=== Portfolio Start ======-->
    <section class="pt-100">
        <div class="container">
            <div class="row">
                <div class="portfolio-container text-center">
                    <!-- Filter Kategori -->
                    <ul id="portfolio-filter" class="list-inline filter-transparent">
                        <li class="active" data-group="all">Semua</li>
                        @foreach ($kategori as $k)
                            <li data-group="{{ $k->kategori }}">{{ $k->kategori }}</li>
                        @endforeach
                    </ul>

                    <!-- Galeri -->
                    <ul id="portfolio-grid" class="three-column hover-two">
                        @foreach ($galeri as $item)
                            <li class="portfolio-item gutter-space" data-groups='["all","{{ $item->kategori }}"]'>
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
            <div class="clearfix mt-4">
                {{ $galeri->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </section>
    <!--=== Portfolio End ======-->

    
</x-frontend>
