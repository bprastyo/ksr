<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="index.php">KSR ADMIN</a>
    </div>
    <!-- /.navbar-header -->

    <ul class="nav navbar-top-links navbar-right">
            
        <!-- /.dropdown -->
        <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
            </a>
            <ul class="dropdown-menu dropdown-user">
                <li><a href="#"><i class="fa fa-user fa-fw"></i> User Profile</a>
                </li>
                <li><a href="#"><i class="fa fa-gear fa-fw"></i> Settings</a>
                </li>
                <li class="divider"></li>
                <li><a href="login.html"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                </li>
            </ul>
            <!-- /.dropdown-user -->
        </li>
        <!-- /.dropdown -->
    </ul>
    <!-- /.navbar-top-links -->

    <div class="navbar-default sidebar" role="navigation">
        <div class="sidebar-nav navbar-collapse">
            <ul class="nav" id="side-menu">
                <!--<li class="sidebar-search">
                    <div class="input-group custom-search-form">
                        <input type="text" class="form-control" placeholder="Search...">
                        <span class="input-group-btn">
                        <button class="btn btn-default" type="button">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                    </div>-->
                    <!-- /input-group -->
                <!--</li>-->
                <!-- Tombol Navigasi -->
                <li>
                    <a href="index.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                </li>
                <li>
                    <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> Laporan & Analisa<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="?hal=page/laporan.php"> Laporan Penjualan</a>
                        </li>
                        <li>
                            <a href="?hal=page/grafik.php"> Grafik Laporan</a>
                        </li>
                        <li>
                            <a href="?hal=page/laba_rugi.php"> Laba Rugi</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>
                <li>
                    <a href="#"><i class="fa fa-utensils fa-fw"></i> Manajemen Produk<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="?hal=page/menu.php"> Daftar Menu</a>
                            </li>
                            <li>
                                <a href="?hal=page/menuform.php"> Tambah Menu</a>
                            </li>
                            <li>
                                <a href="?hal=page/export_produk.php"> Export/Import</a>
                            </li>
                            <li>
                                <a href="?hal=page/stok_opname.php"> Stok Opname</a>
                            </li>
                        </ul>
                </li>
                <li>
                    <a href="#"><i class="fa fa-calculator fa-fw"></i> HPP & BEP<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="?hal=page/hpp.php"> Kelola HPP</a>
                        </li>
                        <li>
                            <a href="?hal=page/bep.php"> Kalkulator BEP</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="?hal=page/kas.php"><i class="fa fa-wallet fa-fw"></i> Pencatatan Kas</a>
                </li>
                <li>
                    <a href="#"><i class="fa fa-bullseye fa-fw"></i> Target Penjualan<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="?hal=page/target.php"> Kelola Target</a>
                        </li>
                        <li>
                            <a href="?hal=page/realisasi_target.php"> Realisasi Target</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fa fa-building fa-fw"></i> Multi Cabang<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="?hal=page/cabang.php"> Data Cabang</a>
                        </li>
                        <li>
                            <a href="?hal=page/supplier.php"> Supplier</a>
                        </li>
                        <li>
                            <a href="?hal=page/pembelian.php"> Pembelian Bahan</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="?hal=page/kategoritambah.php"><i class="fa fa-edit fa-fw"></i> Kategori Menu</a>
                </li>

                <!--
                <li>
                    <a href="#"><i class="fa fa-wrench fa-fw"></i> Pengaturan Lain<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="panels-wells.html">Promo</a>
                        </li>
                        <li>
                            <a href="buttons.html">Diskon</a>
                        </li>
                        <li>
                            <a href="notifications.html">Member<span class="fa arrow"></span></a>
                                <ul class="nav nav-second-level">
                                    <li>
                                        <a href="panels-wells.html">Data Member</a>
                                    </li>
                                    <li>
                                        <a href="buttons.html">Tambah Member</a>
                                    </li>
                                    <li>
                                        <a href="notifications.html">Export</a>
                                </ul>
                    </ul>-->
                    <!-- /.nav-second-level -->

                </li>
                <li>
                    <a href="#"><i class="fa fa-user fa-fw"></i> Operator<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="#">Data Operator</a>
                        </li>
                        <li>
                            <a href="#">Tambah Operator</a>
                        </li>
                        <li>
                            <a href="#">Import Data</a>
                        </li>
                        <li>
                            <a href="#">Export Data</a>
                        </li>
                    </ul>
                </li>
                <li>
                    
                </li>
            </ul>
        </div>
        <!-- /.sidebar-collapse -->
    </div>
    <!-- /.navbar-static-side -->
</nav>