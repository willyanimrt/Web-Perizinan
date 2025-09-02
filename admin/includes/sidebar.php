<div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Dashboard</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Data</div>
                            <a class="nav-link" href="view-karyawan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Karyawan
                            </a>
                                <a class="nav-link" href="view-surat.php?date=<?=date('Y-m-d')?>">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                                Surat Izin
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <?php
                        if (isset($_SESSION['auth_user']) && is_array($_SESSION['auth_user'])) {
                            echo $_SESSION['auth_user']['nama'];
                        } else {
                            echo "User not logged in.";
                        }
                        ?>
                    </div>
                </nav>
            </div>