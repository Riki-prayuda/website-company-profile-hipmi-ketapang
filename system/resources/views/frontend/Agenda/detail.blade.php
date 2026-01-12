<x-frontend>
    <!--=== page-title-section start ===-->
    <section class="title-hero-bg blog-cover-bg"
        style="background:url('{{ url('public/frontend/assets/images/background/background-4.jpg') }}') center center / cover no-repeat;"
        data-stellar-background-ratio="0.2">
        <div class="container">
            <div class="page-title text-center">
                <h1>Detail Agenda</h1>
                <h4 class="text-uppercase mt-30 white-color">Baca Agenda Secara Lengkap</h4>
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
                            <img class="img-responsive" src="{{ url('public/', $agenda->poto) }}" alt="" />
                        </div>
                        <div class="post-info">
                            <h2><a>{{ $agenda->judul_agenda }}</a></h2>
                            <h3 class="tanggal-agenda-info">
                                <span class="fa fa-calendar"> </span>
                                {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat(' j F Y') }}
                            </h3>
                            <h3 class="jam-agenda">
                                <i class="fa fa-clock-o"> </i> Dimulai Jam
                                {{ \Carbon\Carbon::parse($agenda->jam_dimulai)->format('H:i') }} Sampai
                                {{ \Carbon\Carbon::parse($agenda->jam_selesai)->format('H:i') }}
                            </h3>
                            <h3 class="lokasi-agenda-info">
                                <i class="fa fa-map-marker"></i>
                                {{$agenda->lokasi}}
                            </h3>
                        </div>
                    </div>

                    <div class="blog-standard-detail">
                        {!! nl2br(e($agenda->deskripsi)) !!}
                        <blockquote>
                            <p>Agenda ini di tulis pada tanggal
                                {{ $agenda->created_at->format('d-m-Y') }}</p>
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
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($agenda->judul_agenda) }}"
                                        target="_blank">
                                        <i class="fa-brands fa-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode($agenda->judul_agenda . ' ' . url()->current()) }}"
                                        target="_blank">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="mailto:?subject={{ urlencode($agenda->judul_agenda) }}&body={{ urlencode(url()->current()) }}">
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
                        <h4 class="widget-title">Agenda Kegiatan Lainnya</h4>
                        @foreach ($agenda_lain as $item)
                            <div class="berita-lain-item" style="display:flex; margin-bottom:15px;">
                                <div class="thumb"
                                    style="width:80px; height:60px; flex-shrink:0; overflow:hidden; border-radius:6px;">
                                    <img src="{{ url('public/' . $item->poto) }}" alt="{{ $item->judul_agenda }}"
                                        style="width:100%; height:100%; object-fit:cover;">
                                </div>
                                <div class="info" style="margin-left:10px;">
                                    <a href="{{ url('agenda/detail', $item->id) }}"
                                        style="font-size:14px; font-weight:600; color:#222; text-decoration:none; display:block;">
                                        {{ Str::limit($item->deskripsi, 40, '...') }}
                                    </a>
                                    <span style="font-size:12px; color:#888;">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->Format(' d F Y') }}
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
