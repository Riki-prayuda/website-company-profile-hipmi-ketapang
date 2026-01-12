<x-frontend>
    <!--=== page-title-section start ===-->
    <section class="title-hero-bg blog-cover-bg"
        style="background:url('{{ url('public/frontend/assets/images/background/background-3.jpg') }}') center center / cover no-repeat;"
        data-stellar-background-ratio="0.2">
        <div class="container">
            <div class="page-title text-center">
                <h1>Detail Berita</h1>
                <h4 class="text-uppercase mt-30 white-color">Baca Berita Secara Lengkap</h4>
            </div>
        </div>
    </section>
    <!--=== page-title-section end ===-->

    <!--=== Blogs Start ======-->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="post">
                        <div class="detail-berita-img">
                            <img class="img-responsive" src="{{ url('public/', $berita->poto) }}" alt="" />
                        </div>
                        <div class="post-info">
                            <h2><a>{{ $berita->judul_berita }}</a></h2>
                            <h6>{{ $berita->tanggal_publish }}</h6>
                        </div>
                    </div>

                    <div class="blog-standard-detail">
                        {!! nl2br(e($berita->isi_berita)) !!}

                        <blockquote>
                            <p>Berita ini di tulis oleh {{ $berita->penulis }} pada tanggal
                                {{ $berita->created_at->format('d-m-Y') }}</p>
                        </blockquote>
                    </div>
                    <div class="post-controls">
                        <div class="post-share">
                            <ul>
                                <li> Bagikan: </li>
                                <li>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                        target="_blank">
                                        <i class="fa-brands fa-facebook"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($berita->judul_berita) }}"
                                        target="_blank">
                                        <i class="fa-brands fa-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul_berita . ' ' . url()->current()) }}"
                                        target="_blank">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="mailto:?subject={{ urlencode($berita->judul_berita) }}&body={{ urlencode(url()->current()) }}">
                                        <i class="fa fa-envelope"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>


                    </div>

                </div>
                <!--=== Left Side End===-->

                <div class="col-md-3 col-md-offset-1 right-col-rv">






                    {{-- Tambahan: Berita Lainnya --}}
                    <div class="widget sidebar_widget">
                        <h4 class="widget-title">Berita Lainnya</h4>
                        @foreach ($berita_lain as $item)
                            <div class="berita-lain-item" style="display:flex; margin-bottom:15px;">
                                <div class="thumb"
                                    style="width:80px; height:60px; flex-shrink:0; overflow:hidden; border-radius:6px;">
                                    <img src="{{ url('public/' . $item->poto) }}" alt="{{ $item->judul_berita }}"
                                        style="width:100%; height:100%; object-fit:cover;">
                                </div>
                                <div class="info" style="margin-left:10px;">
                                    <a href="{{ url('berita/detail', $item->id) }}"
                                        style="font-size:14px; font-weight:600; color:#222; text-decoration:none; display:block;">
                                        {{ Str::limit($item->judul_berita, 40, '...') }}
                                    </a>
                                    <span style="font-size:12px; color:#888;">
                                        {{ \Carbon\Carbon::parse($item->tanggal_publish)->Format(' d F Y') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>


                </div>
                <!--=== Right Side End ===-->
            </div>
        </div>
    </section>
    <!--=== Blogs End ======-->
    <!--=== GO TO TOP  ===-->
    <a href="#" id="back-to-top" title="Back to top">&uarr;</a>
    <!--=== GO TO TOP End ===-->
    </div>
</x-frontend>
