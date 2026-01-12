      <div class="container">

          <!--=== Start Header Navigation ===-->
          <div class="navbar-header">
              <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu"> <i
                      class="fa fa-bars"></i> </button>
              <div class="logo"> <img class="logo logo-display"
                      src="{{ url('public/frontend') }}/assets/images/logo-hipmi-putih.png" alt="Logo HIPMI Ketapang">
                  <img class="logo logo-scrolled" src="{{ url('public/frontend') }}/assets/images/logo-hipmi-hitam.png"
                      alt="Logo HIPMI Ketapang"> </a> </div>
          </div>
          <!--=== End Header Navigation ===-->

          <!--=== Collect the nav links, forms, and other content for toggling ===-->
          <div class="collapse navbar-collapse" id="navbar-menu">
              <ul class="nav navbar-nav" data-in="fadeIn" data-out="fadeOut">
                  <li class="dropdown megamenu-fw"> <a href="/">Beranda</a>
                      <ul class="-menu megamenu-content" role="menu">

                      </ul>
                  </li>

                  <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown">Tentang
                          Kami</a>
                      <ul class="dropdown-menu">
                        <li class="dropdown"><a href="{{url('/tentang')}}">Tentang Hipmi</a></li>
                          <li class="dropdown"> <a href="{{ url('/sejarah') }}">Sejarah Hipmi</a>
                          </li>
                          
                          <li class="dropdown"><a href="{{url('/struktur-organisasi')}}">Struktur Organisasi</a></li>
                      </ul>
                  </li>

                  <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown">Agenda &
                          Berita</a>
                      <ul class="dropdown-menu">
                          <li><a href="{{ url('/agenda') }}">Agenda</a></li>
                          <li><a href="{{ url('/berita') }}">Berita</a></li>
                      </ul>
                  </li>
                  <li class="dropdown"><a href="{{ url('/galeri') }}">Galeri</a>
                  </li>

                  <li class="dropdown"> <a href="{{ url('/kontak') }}">Kontak</a>


              </ul>
              </li>
              </ul>
          </div>
          <!--=== /.navbar-collapse ===-->
      </div>
      </nav>
