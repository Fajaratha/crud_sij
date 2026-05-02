<aside class="sidenav tniau-sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4">

    <div class="sidenav-header tniau-sidenav-header">
        <a class="navbar-brand m-0">
            <span class="tniau-brand-title">TNI AU</span>
            <span class="tniau-brand-sub d-block mt-1">Sistem SIJ</span>
        </a>
    </div>

    <hr class="horizontal dark mt-0">

    <div class="collapse navbar-collapse w-auto">
        <ul class="navbar-nav">

            <!-- ADMIN MENU -->
            @if(auth()->check() && auth()->user()->role == 'admin')

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.index') }}">
                    <i class="ni ni-single-02 text-tniau"></i>
                    <span class="nav-link-text ms-1">Admin</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('pimpinan.index') }}">
                    <i class="ni ni-badge text-tniau-sky"></i>
                    <span class="nav-link-text ms-1">Pimpinan</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('prajurit.index') }}">
                    <i class="ni ni-user-run text-tniau"></i>
                    <span class="nav-link-text ms-1">Prajurit</span>
                </a>
            </li>

            <li class="nav-item">
                 <a class="nav-link" href="{{ route('sij.index') }}">
                    <i class="ni ni-paper-diploma text-tniau-gold"></i>
                    <span class="nav-link-text ms-1">Surat Ijin Jalan</span>
                </a>
            </li>

            @endif


            <!-- PRAJURIT MENU -->
            @if(auth()->check() && auth()->user()->role == 'prajurit')

            <li class="nav-item">
                <a class="nav-link" href="{{ route('prajurit.index') }}">
                    <i class="ni ni-collection text-tniau"></i>
                    <span class="nav-link-text ms-1">Riwayat SIJ</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('prajurit.ajukan') }}">
                    <i class="ni ni-paper-diploma text-tniau-gold"></i>
                    <span class="nav-link-text ms-1">Ajukan Surat</span>
                </a>
            </li>

            @endif

            <!-- LOGOUT -->
            <li class="nav-item mt-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="nav-link btn btn-link text-danger">
                        <i class="ni ni-button-power"></i>
                        <span class="nav-link-text ms-1">Logout</span>
                    </button>
                </form>
            </li>

        </ul>
    </div>

</aside>