<nav class="main-header navbar navbar-expand navbar-dark"
    style="background: linear-gradient(90deg, #004D40, #00251A); padding: 0 15px;">
    <!-- Left navbar -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- Right navbar -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown"> 
            <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#" aria-expanded="false">
                <i class="fa fa-user-circle fa-lg text-white mr-2"></i>
                <span class="text-white font-weight-bold">
                    {{ session('admin_name') ?? 'Admin' }}
                </span>
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow-sm border-0"
                style="min-width: 180px; border-radius: 10px;">
                <div class="dropdown-header text-center bg-teal text-white" style="border-radius: 10px 10px 0 0;">
                    <strong>Administrator</strong>
                </div>

                <a href="{{ url('backend/data_admin/' . session('admin_id')) }}" class="dropdown-item">
                    <i class="fa fa-user mr-2 text-teal"></i> Profil Saya
                </a>
                <a href="{{ url('backend/data_admin/' . session('admin_id').'/edit')}}" class="dropdown-item">
                    <i class="fa fa-edit mr-2 text-teal"></i> Edit Data
                </a>

                <div class="dropdown-divider"></div>

                <a href="{{ route('admin.logout') }}" class="dropdown-item text-danger"
                    onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa fa-sign-out-alt mr-2"></i> Log Out
                </a>
            </div>
        </li>
    </ul>
</nav>
