<aside class="main-sidebar sidebar-dark-primary elevation-4"
    style="background: linear-gradient(180deg, #004D40, #00251A)">
    <!-- Brand Logo -->
    <a href="" class="brand-link">
        <img src="{{ url('public/backend') }}/dist/img/Logo_hipmi.png" alt="Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">HIPMI KETAPANG</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ url('public/backend') }}/dist/img/admin.jpg" class="img-circle elevation-2"
                    alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">admin</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="{{ url('backend') }}"class="nav-link ">
                        <i class="nav-icon fas fa-home"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <!-- Submenu: berita & agenda mulai -->
                <li class="nav-item has-treeview  {{ request()->is('backend/agenda*') || request()->is('backend/berita*') ? 'menu-open' : '' }}">

                    <a href="#" class="nav-link">
                        <p>
                            Berita & Agenda
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ url('backend/agenda') }}"
                                class="nav-link {{ request()->is('backend/agenda*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-calendar"></i>
                                <p>Data Agenda</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ url('backend/berita') }}"
                                class="nav-link {{ request()->is('backend/berita*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-newspaper"></i>
                                <p>Data Berita</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- Submenu: berita & agenda selesai --}}


                {{-- Submenu: Tentang Kami mulai --}}
                <li class="nav-item has-treeview {{ request()->is('backend/struktur_organisasi*') || request()->is('backend/visi_misi*') ? 'menu-open' : '' }}">

                    <a href="#" class="nav-link">
                        <p>
                            Tentang Kami
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('backend/struktur_organisasi') }}"
                                class="nav-link {{ request()->is('backend/struktur_organisasi*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-sitemap"></i>
                                <p>Data Struktur Organisasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('backend/visi_misi') }}"
                                class="nav-link {{ request()->is('backend/visi_misi*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-lightbulb"></i>
                                <p>Visi & Misi</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- Submenu: tentang kami selesai --}}


                {{-- Submenu: Gambar mulai --}}
                <li class="nav-item has-treeview {{ request()->is('backend/galeri*') || request()->is('backend/slide_foto*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <p>
                            Gambar
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('backend/galeri') }}"
                                class="nav-link {{ request()->is('backend/galeri*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-images"></i>
                                <p>Data Galeri</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('backend/slide_foto') }}"
                                class="nav-link {{ request()->is('backend/slide_foto*') ? 'active' : '' }}">
                                <i class="nav-icon fa fa-sliders-h"></i>
                                <p>Data Slide Foto</p>
                            </a>
                        </li>

                    </ul>
                </li>
                {{-- Submenu: Gambar selesai --}}


                <li class="nav-item">
                    <a href="{{ url('backend/data_admin') }}"
                        class="nav-link {{ request()->is('backend/data_admin*') ? 'active' : '' }}">
                        <i class="nav-icon fa fa-user-shield"></i>
                        <p>Data Admin</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
