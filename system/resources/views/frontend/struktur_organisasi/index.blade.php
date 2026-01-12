<x-frontend>
    <section class="title-hero-bg portfolio-cover-bg"
        style="background:url('{{ url('public/frontend/assets/images/background/background-2.jpg') }}')center center / cover no-repeat;"
        data-stellar-background-ratio="0.2">
        <div class="container">
            <div class="page-title text-center">
                <h1>Struktur Organisasi</h1>
                <h4 class="text-uppercase mt-30 white-color">HIPMI Ketapang</h4>
            </div>
        </div>
    </section>
    <!--=== Our Team Start ======-->
    <section class="white-bg pt-0 team-page-section">
        <div class="container">
            <div class="row">
                
            </div>
            <div class="row mt-50">
                <!-- Team Block -->
                @foreach ($organisasi as $item)               
                <div class="team-block col-lg-4 col-md-4 col-sm-12" >
                    <div class="inner-box wow fadeInLeft"style=" height: 530px;" data-wow-delay="0ms" data-wow-duration="1500ms">
                       
                        <div class="image">
                            <img src="{{url('public/'. $item->poto)}}" />
                        </div>
                        <div class="lower-content">
                            <h3><a href="#">{{$item->nama}}</a></h3>
                            <div class="designation">{{$item->jabatan}}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!--=== Our Team End ======-->



   
   

</x-frontend>
