@extends('layouts.master')

@section('title')
    Facture Avoir
@endsection

@section('content')


<div class="pagetitle text-center mb-4">
    <h1></h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Facture</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-sm-12"> <!-- Modifier la taille de la colonne pour qu'elle occupe toute la largeur sur les petits écrans -->
            <div class="card p-2 invoice-print">
                <div class="card-body">
                    <div class="text-center"> <!-- Centrage du contenu -->
                        <h5 class="card-title mb-2 fs-5">Nom du restaurant</h5>
                        <p class="fs-7 mb-1">RCCM: [RCCM]</p>
                        <p class="fs-7 mb-1">IFU: [IFU]</p>
                        <p class="fs-7 mb-1">Adresse: [Adresse]</p>
                        <p class="fs-7 mb-1">Téléphone: [Téléphone]</p>
                    </div>
                </div>

                <div class="card top-selling overflow-auto mt-2">
                    <div class="card-body pb-0">
                        <h5 class="card-title fs-6 mb-3 text-center">Reçu de caisse <span></span></h5>
                        <table class="table table-bordered border-primary">
                            <thead>
                                <tr>
                                    <th scope="col" class="fs-7 text-center">Articles</th>
                                    <th scope="col" class="fs-7 text-center">Qté</th>
                                    <th scope="col" class="fs-7 text-center">P.U</th>
                                    <th scope="col" class="fs-7 text-center">Total</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                 @foreach($finalMenus as $menu)
                                    <tr>
                                        <td class="fs-7 text-center">{{$menu['name']}}</td>
                                        <td class="fs-7 text-center">{{$menu['quantity']}}</td>
                                        <td class="fs-7 text-center">{{$menu['price']}}</td>
                                        <td class="fs-7 text-center">{{$menu['quantity'] * $menu['price']}}</td>
                                    </tr>
                                 @endforeach
                                    
                                <tr>
                                    <td colspan="3" class="fs-7 text-center">Total</td>
                                    <td class="fs-7 text-center"><strong>{{$total}}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card top-selling overflow-auto mt-2">
                    <div class="card-body pb-0">
                        <h5 class="card-title fs-6 mb-3 text-center">TVA</h5>
                        <p class="fs-7 mb-1 text-center">TVA [X]: 18%</p>
                        <p class="fs-7 mb-1 text-center">Valeur (TVA): {{$tva}}</p>
                        <p class="fs-7 mb-1 text-center"><strong>Total Net à payer (TTC):</strong> {{$tva}}</p>
                        <p class="fs-7 mb-1 text-center">Opérateur: Nom de l'opérateur</p>
                    </div>
                </div>
                
                <!-- Section d'informations supplémentaires -->
                <div class="card top-selling overflow-auto mt-2">
                    <div class="card-body pb-0">
                        <h5 class="card-title fs-6 mb-3 text-center">Code MeCeF / DGI:</h5>
                        <center><p>{{$response['codeMECeFDGI']}}</p> </center>
                        <div class="text-center">
                            
                            <p>MECeF NIM: {{$response['nim']}}</p>
                            <p>MECeF COMPTEUR: {{$response['counters']}}</p>
                            <p>MECeF HEURE: {{$response['dateTime']}}</p>
                            <!-- Ajouter l'image du code QR centrée -->
                            <img src="https://api.qrserver.com/v1/create-qr-code/?data={{$response['qrCode']}}" alt="Code QR" style="display: block; margin: 0 auto; width: 100px">
                        </div>
                    </div>
                </div>
                
                
                <!-- Message de remerciement -->
                <div class="footer text-center mt-3">
                    <p class="fs-7 mb-1">MERCI ET À BIENTÔT</p>
                </div>
            </div>
        </div>

        <!-- Bouton Imprimer -->
        <div class="col-xl-2 col-sm-12"> <!-- Modifier la taille de la colonne pour qu'elle occupe toute la largeur sur les petits écrans -->
            <div class="card p-2 mb-4"> <!-- Ajout d'une classe 'mb-4' pour ajouter un espacement en bas sur les petits appareils -->
                <div class="card-body"> <!-- Déplacer le contenu des boutons ici -->
                    <div class="text-center"> <!-- Centrage des boutons -->
                        <button class="btn btn-primary print_invoice">Imprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        $('.print_invoice').on('click', function() {
            let printBody = $('.invoice-print');
            let originalContents = $('body').html();

            $('body').html(printBody.html());

            window.print();

            $('body').html(originalContents);

        })
    </script>
@endsection
