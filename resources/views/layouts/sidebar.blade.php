<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{ url(auth()->user()->foto ?? '') }}" class="img-circle img-profil" alt="User Image">
            </div>
            <div class="pull-left info">
                <p>{{ auth()->user()->name }}</p>
                <a href="#"><i class="fa fa-circle text-success"></i> En ligne</a>
            </div>
        </div>

        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <li>
                <a href="{{ route('dashboard') }}">
                    <i class="fa fa-dashboard"></i> <span>Tableau de bord</span>
                </a>
            </li>

            <!-- Menu pour le niveau 1 et 3 -->
            @if (auth()->user()->level == 1 || auth()->user()->level == 3)
                <li class="header">Menu</li>
                <li>
                    <a href="{{ route('kategori.index') }}">
                        <i class="fa fa-cube"></i> <span>Catégories</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('produk.index') }}">
                        <i class="fa fa-cubes"></i> <span>Produits</span>
                    </a>
                </li>
                @if (auth()->user()->level == 2 || auth()->user()->level == 1)
                    
                    <li>
                        <a href="{{ route('member.index') }}">
                            <i class="fa fa-id-card"></i> <span>Clients</span>
                        </a>
                    </li>
                @endif

                <li>
                    <a href="{{ route('supplier.index') }}">
                        <i class="fa fa-truck"></i> <span>Fournisseurs</span>
                    </a>
                </li>
                <li class="header">TRANSACTION</li>
                @if (auth()->user()->role != 'magasinier')
                <li>
                    <a href="{{ route('pengeluaran.index') }}">
                        <i class="fa fa-money"></i> <span>Dépenses</span>
                    </a>
                </li>
                @endif
                <li>
                    <a href="{{ route('pembelian.index') }}">
                        <i class="fa fa-download"></i> <span>Entrées</span>
                    </a>
                </li>
                @if (auth()->user()->role != 'magasinier')
                <li>
                    <a href="{{ route('penjualan.index') }}">
                        <i class="fa fa-dollar"></i> <span>Ventes</span>
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('transaksi.baru') }}">
                        <i class="fa fa-cart-plus"></i> <span>Nouvelle Transaction</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('transaksi.index') }}">
                        <i class="fa fa-cart-arrow-down"></i> <span>Transactions Actives</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('penjualan.factures_non_normalisees') }}">
                        <i class="fa fa-file-pdf-o"></i> <span>Factures non normalisées</span>
                    </a>
                </li>
                {{-- listes factures normalisées --}}
                <li>
                    <a href="{{ route('penjualan.factures_normalisees') }}">
                        <i class="fa fa-file-pdf-o"></i> <span>Factures normalisées</span>
                    </a>
                </li>
                <li class="header">RAPPORT</li>
                <li>
                    <a href="{{ route('laporan.index') }}">
                        <i class="fa fa-file-pdf-o"></i> <span>Rapport</span>
                    </a>
                </li>
                <li class="header">SYSTEME</li>
                <li>
                    <a href="{{ route('user.index') }}">
                        <i class="fa fa-users"></i> <span>Utilisateurs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('setting.index') }}">
                        <i class="fa fa-cogs"></i> <span>Paramètres</span>
                    </a>
                </li>
            @endif
             @endif

            <!-- Menu pour le niveau 2 (Caissier) uniquement pour "Clients" -->
            @if (auth()->user()->level == 2)
                <li class="header">Menu</li>
                <li>
                    <a href="{{ route('member.index') }}">
                        <i class="fa fa-id-card"></i> <span>Clients</span>
                    </a>
                </li>
            @endif
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
