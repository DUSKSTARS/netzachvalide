<header class="main-header">
    <!-- Logo -->
    <a href="index2.html" class="logo">
        @php
            $words = explode(' ', $setting->nama_perusahaan);
            $word  = '';
            foreach ($words as $w) {
                $word .= $w[0];
            }
        @endphp
        <span class="logo-mini">{{ $word }}</span>
        <span class="logo-lg"><b>{{ $setting->nama_perusahaan }}</b></span>
    </a>
    <nav class="navbar navbar-static-top">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="{{ url(auth()->user()->foto ?? '') }}" class="user-image img-profil" alt="User Image">
                        <span class="hidden-xs">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="user-header">
                            <img src="{{ url(auth()->user()->foto ?? '') }}" class="img-circle img-profil" alt="User Image">
                            <p>
                                {{ auth()->user()->name }} - {{ auth()->user()->email }}
                            </p>
                        </li>
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="{{ route('user.profil') }}" class="btn btn-primary btn-flat">Mon Profil</a>
                            </div>
                            <div class="pull-right">
                                <a href="#" class="btn btn-danger btn-flat" onclick="$('#logout-form').submit()">
                                    <i class="fa fa-power-off"></i> Déconnexion
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <style>
        /* Styles pour la visibilité des boutons sur mobile */
        .btn-primary {
            background-color: #007bff !important; /* Couleur de fond pour le bouton Profil */
            border-color: #007bff !important; /* Couleur de bord pour le bouton Profil */
            color: white !important; /* Texte blanc */
        }

        .btn-danger {
            background-color: #dc3545 !important; /* Couleur de fond pour le bouton Déconnexion */
            border-color: #dc3545 !important; /* Couleur de bord pour le bouton Déconnexion */
            color: white !important; /* Texte blanc */
        }

        /* Styles supplémentaires pour les boutons sur mobile */
        .btn-flat {
            padding: 10px 15px !important; /* Ajuster le padding pour rendre les boutons plus cliquables */
            font-size: 14px !important; /* Ajuster la taille de police */
        }
    </style>
</header>

<form action="{{ route('logout') }}" method="post" id="logout-form" style="display: none;">
    @csrf
</form>
