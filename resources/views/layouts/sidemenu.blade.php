<div class="nav-left-sidebar sidebar-dark">
    <div class="menu-list">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="d-xl-none d-lg-none" href="#">Dashboard</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav flex-column">
                    <li class="nav-divider text-light">Menu</li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.index') }}">
                            <i class="fa fa-fw fa-user-circle text-light"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-divider text-light">Features</li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('buku.index') }}">
                            <i class="fas fa-fw fa-book text-light"></i> Data Buku
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('diskon.index') }}">
                            <i class="fas fa-fw fa-percent text-light"></i> Data Diskon
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('jenis.index') }}">
                            <i class="fas fa-fw fa-tags text-light"></i> Data Jenis
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kasir.index') }}">
                            <i class="fas fa-fw fa-user-tie text-light"></i> Data Kasir
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pembeli.index') }}">
                            <i class="fas fa-fw fa-users text-light"></i> Data Pembeli
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('transaksi.index') }}">
                            <i class="fas fa-fw fa-shopping-cart text-light"></i> Data Transaksi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#submenu-6"
                            aria-controls="submenu-6" aria-expanded="false">
                            <i class="fas fa-fw fa-file text-light"></i> Pages
                        </a>
                        <div id="submenu-6" class="collapse submenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Blank Page</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-divider mt-3 text-light">Account</li>

                    <li class="nav-item mt-2">
                        <a class="nav-link d-flex align-items-center text-danger" href="#" onclick="logoutModal()">
                            <i class="fas fa-power-off mr-2 text-danger"></i>
                            <span><strong><b class="text-danger">Logout</b></strong></span>
                        </a>

                        <form id="logout-form" action="{{ route('actionLogout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
<style>
    
.nav-left-sidebar.sidebar-dark {
    background-color: #09579fff !important; 
}

.nav-left-sidebar .nav-link {
    color: #e2e8f0 !important; 
    transition: 0.3s;
}

.nav-left-sidebar .nav-link:hover {
    background-color: #d9dee6c7 !important; 
    color: #ffffff !important;
}

.nav-left-sidebar .nav-link.active {
    background-color: #3b82f6 !important; 
    color: white !important;
}
</style>

<script>
    function logoutModal() {
        Swal.fire({
            title: 'Yakin ingin logout?',
            text: "Anda akan keluar dari sistem.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    }
</script>
