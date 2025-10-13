{{--@extends('layouts.Gdashordapp');--}}
@extends('layouts.master')

@section('title')
    Facture d'avoir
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
            <div class="card p-2">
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
                                @php
                                    $total = 0;
                                   
                                    //dd($factureId);
                                   // Récupérer les détails de la facture de vente depuis la base de données
                                    $factureVente = DB::table('dgi_factures')
                                                        ->where('id', $factureId)
                                                        ->first();

                                    //dd($factureVente);
                                  // Récupérer les détails des produits associés à la facture de vente
                                    $products = DB::table('dgi_facture_details')
                                                    ->where('dgi_facture_id', $factureVente->id)
                                                    ->get();
                                    
                                    // Construire les données de la facture d'avoir à partir des données de la facture de vente et des produits
                                    $finalMenus = [];
                                    foreach ($products as $product) {
                                        $finalMenus[] = [
                                            'name' => $product->nom_produit,
                                            'price' => (int)($product->price), // Convertir le prix en cents
                                            'quantity' => $product->quantity,
                                            'taxGroup' => $product->taxGroup, // À adapter si nécessaire
                                        ];
                                    }
                                
                                @endphp
                                @foreach($finalMenus as $menus)
                                    <tr>
                                        <td class="fs-7 text-center">{{$product->nom_produit}}</td>
                                        <td class="fs-7 text-center">{{$product->quantity}}</td>
                                        <td class="fs-7 text-center">{{$product->price}}</td>
                                        <td class="fs-7 text-center">{{$product->quantity * $product->price}}</td>
                                    </tr>
                                    @php
                                        $total += $product->quantity * $product->price;
                                    @endphp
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
                        <p class="fs-7 mb-1 text-center">TVA [B]: {{$response['tb']}}%</p>
                        <p class="fs-7 mb-1 text-center">Valeur (TVA): {{$response['vab']}}</p>
                        <p class="fs-7 mb-1 text-center"><strong>Total Net à payer (TTC):</strong> {{$response['total'] + $response['vab']}}</p>
                        <p class="fs-7 mb-1 text-center">Opérateur: Nom de l'opérateur</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons -->
        <div class="col-xl-2 col-sm-12"> <!-- Modifier la taille de la colonne pour qu'elle occupe toute la largeur sur les petits écrans -->
            <div class="card p-2 mb-4"> <!-- Ajout d'une classe 'mb-4' pour ajouter un espacement en bas -->
                <div class="card-body"> 
                    <div class="text-center"> <!-- Centrage des boutons -->
                        <a type="button" href="{{ url()->previous() }}" class="btn btn-danger mb-2">Annuler</a>
                        <form action="{{ route('confirm.factureAvoir', ['uid' => $response['uid'], 'facture_id' => $factureId]) }}" method="POST">
                            @csrf
                            
                             <!-- Champs pour les données de FactureNormalise -->
                            <input type="hidden" name="total" value="{{ $total }}">
                            <input type="hidden" name="tva" value="{{$response['vab']}}">
                            
                            <!-- Ajout des champs pour le nom du client, le numéro du client et le serveur -->
                            <input type="hidden" name="nom_client" value="Nom du client">
                            <input type="hidden" name="numero_client" value="Numéro du client">
                            <input type="hidden" name="serveur" value="Serveur">
                            
                            <input type="hidden" name="menus" value="{{json_encode($finalMenus)}}">
                            <input type="hidden" name="tva" value="{{$response['vab']}}">
                            <input type="hidden" name="total" value="{{$response['total']}}">
                            <button type="submit" class="btn btn-primary">Confirmer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
