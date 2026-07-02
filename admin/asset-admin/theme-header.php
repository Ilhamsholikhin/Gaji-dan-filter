<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <img src="asset-admin/logo_uniska.png" alt="UNISKA Logo" style="height:40px; margin-left:10px; margin-right:15px;">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="dropdown" href="#" role="button">
                <i class="fas fa-th-large"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-header">
                    <img src="asset-admin/logo_uniska.png" alt="Logo" style="max-height: 50px;">
                </span>
                <span class="dropdown-item dropdown-header">Pengaturan Pengguna</span>
                <a href="https://phppasswordhash.com" class="dropdown-item">
                    <i class="fas fa-key mr-2"></i> Ubah Password
                </a>
                <a class="dropdown-item" href="logout.php" onClick="javascript: return confirm('Konfirmasi akan logout?');">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
                <img src="asset-admin/logo_uniska.png" alt="UNISKA Logo" style="height:30px; margin-left:15px;">
            </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->