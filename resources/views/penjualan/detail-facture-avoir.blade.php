@extends('layouts.master')

@section('title')
    Facture
@endsection

@section('content')

@php
    $setting = \App\Models\Setting::first();
    $id = Session::get('id_facture_avoir');
    $invoice = \App\Models\FactureAvoir::where('id', $id)->first();
    $factureDgi = \App\Models\DgiFacture::where('id', $invoice->dgi_facture_id)->first();
    $details = \Illuminate\Support\Facades\DB::table('dgi_facture_details')
                ->where('dgi_facture_id', $invoice->dgi_facture_id)
                ->get();
                
@endphp

{{-- <style>
    .ticket {
        width: 58mm;
        max-width: 100%;
        font-family: 'Courier', monospace;
        font-size: 12px;
        line-height: 1.5;
        text-align: center;
        padding: 10px;
        border: 1px dashed black;
        margin: auto;
    }

    .ticket hr {
        border: none;
        border-top: 1px dashed black;
        margin: 5px 0;
    }

    .ticket .title {
        font-size: 14px;
        font-weight: bold;
    }

    .ticket table {
        width: 100%;
        text-align: left;
    }

    .ticket table th, .ticket table td {
        font-size: 12px;
        padding: 2px;
    }

    .ticket .total {
        font-size: 14px;
        font-weight: bold;
    }

    .qrcode {
        margin-top: 10px;
        text-align: center;
    }

    .qrcode img {
        width: 100px;
        height: 100px;
    }

    .button-container {
        margin-top: 10px;
        display: flex;
        justify-content: space-between;
    }

    .btn {
        padding: 5px 10px;
        font-size: 12px;
        cursor: pointer;
    }

    .btn-success {
        background-color: green;
        color: white;
        border: none;
    }

    .btn-danger {
        background-color: red;
        color: white;
        border: none;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        .ticket, .ticket * {
            visibility: visible;
        }
        .ticket {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none;
            box-shadow: none;
        }
        .button-container {
            display: none; /* Cacher les boutons à l'impression */
        }
    }
</style> --}}

{{-- <section class="content">
    <div class="ticket" id="ticket-content">
        <div class="title">{{ strtoupper($setting->nama_perusahaan) }}</div>
        <div>{{ strtoupper($setting->alamat) }}</div>
        <div>Tel: {{ strtoupper($setting->telepon) }}</div>
        <hr>
        <!--<div><strong>Date:</strong> {{ date('d-m-Y H:i') }}</div>-->
        <div><strong>Date:</strong> {{ $invoice->date_time }}</div>
        <div><strong>Client:</strong> {{ $invoice->nom_client }}</div>
        <div><strong>Tel:</strong> {{ $invoice->numero_client }}</div>
        <hr>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Qté</th>
                    <th>PU</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($details as $item)
                    <tr>
                        <td>{{ $item->nom_produit }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <hr>
        <div><strong>Code MECeF:</strong> {{ $invoice->code_MeCeF_DGI }}</div>
        <div><strong>NIM:</strong> {{ $invoice->nim }}</div>
        <div><strong>Counters:</strong> {{ $invoice->counters }}</div>
        <div><strong>Vendeur:</strong> {{ $invoice->operator }}</div>
        <hr>
        <div class="total">Total: {{ number_format($invoice->total - $invoice->tva, 2) }} F CFA</div>
        <div><strong>TVA:</strong> {{ number_format($invoice->tva, 2) }} F CFA</div>
        <div class="total">Total TTC: {{ number_format($invoice->total, 2) }} F CFA</div>
        <hr>
        <!-- Affichage du QR Code -->
        @if(!empty($invoice->qr_code))
            <div class="qrcode">
                <img src="https://api.qrserver.com/v1/create-qr-code/?data={{$invoice->qr_code}}" alt="Code QR">
            </div>
            <hr>
        @endif
        <div>Merci pour votre achat !</div>
        <hr>
        <!-- Boutons de confirmation -->
        <div class="button-container">
            <button onclick="printAndDownload()" class="btn btn-success">Imprimer et Télécharger</button>
        </div>
    </div>
</section> --}}

<style>
    .table-casiers {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-family: 'Courier', monospace;
        font-size: 13px;
    }

    .table-casiers th,
    .table-casiers td {
        border: 1px solid #000;
        padding: 6px;
        text-align: left;
    }

    .table-casiers .text-right {
        text-align: right;
    }

    .table-casiers .section-title {
        font-weight: bold;
        font-size: 16px;
        text-align: center;
        background-color: #f0f0f0;
        border: 1px solid #000;
    }

    .table-casiers .table-header {
        background-color: #e0e0e0;
        font-weight: bold;
    }

    .ticket {
        width: 100%;
        max-width: 800px;
        font-family: 'Courier', monospace;
        font-size: 13px;
        line-height: 1.5;
        text-align: left;
        padding: 30px;
        border: 1px solid black;
        margin: auto;
    }

    .ticket-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .totals{
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .ticket-header .company-info {
        display: flex;
        flex-direction: column;
        justify-content: space-evenly; /* centre verticalement le contenu pour une meilleure apparence */
        padding-right: 12px;
    }

    .ticket-header .qrcode {
        width: 120px;
        height: 120px; /* hauteur fixe ; .company-info s'étire pour correspondre */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ticket-header .qrcode img {
        width: 100%;
        height: auto;
    }

    .ticket hr {
        border: none;
        border-top: 1px dashed black;
        margin: 10px 0;
    }

    .ticket .title {
        font-size: 20px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 5px;
    }

    .ticket table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .ticket table th,
    .ticket table td {
        border: 1px solid #000;
        padding: 6px;
        font-size: 13px;
        text-align: left;
    }

    .ticket .totals {
        margin-top: 15px;
        font-weight: bold;
    }

    .button-container {
        margin-top: 15px;
        display: flex;
        justify-content: flex-end;
    }

    .btn {
        padding: 6px 12px;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-success {
        background-color: green;
        color: white;
        border: none;
    }  

    @media print {
        body * {
            visibility: hidden;
        }

        .ticket, .ticket * {
            visibility: visible;
        }

        .ticket {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none;
            box-shadow: none;
        }

        .button-container {
            display: none;
        }
    }

    .company-header .title {
        text-align: center;
        font-size: 20px; /* conserve l'apparence existante */
        font-weight: bold;
        margin-bottom: 6px;
    }

    .company-header .ifu-rccm {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 17px;
        width: 100%;
        max-width: 800px; /* même largeur que .ticket */
        margin: 0 auto 6px; /* centre horizontalement et espace en bas */
        gap: 12px;
    }

    .company-header .ifu-rccm > div {
        width: 50%;
        text-align: left;
    }

    .company-header .ifu-rccm > div:first-child { text-align: left; }
    .company-header .ifu-rccm > div:last-child  { text-align: right; }

    .company-header .company-center {
        text-align: center;
        margin-top: 6px;
    }
</style>

<section class="content">
    <div class="ticket" id="ticket-content">
        <div class="company-header">
            <div class="title">{{ strtoupper($setting->nama_perusahaan) }} ({{ strtoupper($setting->nom) }})</div>
            
            <div class="ifu-rccm">
                <div>
                    <div><strong>IFU : </strong></div>
                    <div><strong>RCCM : </strong></div>
                </div>
                <div>
                    <div><strong>{{ strtoupper($setting->ifu) }}</strong></div>
                    <div><strong>{{ strtoupper($setting->rccm) }}</strong></div>
                </div>
            </div>

            <div class="company-center">
                <div>{{ strtoupper($setting->alamat) }}</div>
                <div>{{ strtoupper($setting->telepon) }}</div>
                <div>{{ $setting->email }}</div>
            </div>
        </div>
        <hr>

        <div class="ticket-header">
            <div class="company-info">
                <div><strong>Vendeur:</strong> {{ $invoice->operator }}</div>
                <div><strong>Code Vendeur:</strong> {{ $factureDgi->code_vendeur }}</div>
                <div><strong>Client:</strong> {{ $invoice->nom_client }}</div>
                <div><strong>Ifu Client:</strong> {{ $invoice->ifuclient }}</div>
                <div><strong>Tel Client:</strong> {{ $invoice->numero_client }}</div>
            </div>

            @if(!empty($invoice->qr_code))
                <div class="qrcode">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?data={{$invoice->qr_code}}" alt="QR Code">
                </div>
            @endif
        </div>

        <hr>

        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Qté</th>
                    <th>PU TTC</th>
                    <th>Total TTC</th>
                </tr>
            </thead>
            <tbody>
                
                @foreach($details as $item)
                    <tr>
                        
                        <td>
                            [{{ $item->taxGroup == "A" ? "A-EX" : $item->taxGroup ?? 'N/A' }}]  {{ $item->nom_produit }} <br>
                            <small class="text-muted">{{ $item->categorie ?? 'Sans catégorie' }}</small>
                        </td>
                        </td>
                        <td>{{ $item->quantity }}</td>
                        <td>-{{ number_format($item->price, 2) }}</td>
                        <td>-{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div>
                <p><strong>Ref. de fact. orig.:</strong> {{ $factureDgi['code_MeCeF_DGI'] }}</p>
                <p><strong>Code MECeF Avoir:</strong> {{ $invoice->code_MeCeF_DGI }}</p>
                <p><strong>NIM:</strong> {{ $invoice->nim }}</p>
                <p><strong>Counters:</strong> {{ $invoice->counters }}</p>
                <div><strong>Date:</strong> {{ $invoice->date_time }}</div>
            </div>
            <div> 
                @php
                    // Vérifier s'il y a au moins un élément avec taxGroup == 'B'
                    $hasB = $details->contains('taxGroup', 'B');

                    // Vérifier strictement avec callback (sécurise si clé absente)
                    $hasA = $details->contains(fn($d) => ($d->taxGroup ?? null) === 'A');

                    // Somme des champs "total" pour les éléments dont taxGroup == 'A'
                    $sumA = $details
                        ->filter(fn($d) => trim((string)($d->taxGroup ?? '')) === 'A')
                        ->sum('total');
                    
                    // Somme des champs "total" pour les éléments dont taxGroup == 'B'
                    $sumB = $details
                        ->filter(fn($d) => trim((string)($d->taxGroup ?? '')) === 'B')
                        ->sum('total');
                @endphp
                
                @if($hasB)
                    <p><strong>Total HT [B] -18% :</strong> -{{ number_format($sumB - $invoice->tva, 2) }} F CFA</p>
                    <p><strong>Total TVA [B] 18% :</strong> -{{ number_format($invoice->tva, 2) }} F CFA</p>
                @endif
                @if($hasA)
                    <p><strong>EXONERES :</strong> -{{ number_format($sumA, 2) }} F CFA</p>
                @endif

                <p><strong>TOTAL :</strong> -{{ number_format($invoice->total, 2) }} F CFA</p>
            </div>
        </div>
        {{-- <div>
            @foreach($casiers as $casier)
                <tr>
                    <td>Type casier : {{ $casier->type_casier }}  - DusMaintenant : {{ $casier->dus }}</td>
                    <td>DusAvant : {{ $casier->dus_avant }}  -  Apporter : {{ $casier->apportes }}</td>
                </tr><br>
            @endforeach
        </div> --}}
        <!--section des casiers-->
        {{-- <table class="table-casiers">
            <tr>
                <td colspan="4" class="section-title">Informations sur les casiers</td>
            </tr>
            <tr class="table-header">
                <th>Type casier</th>
                <th>Dus</th>
                <th>Dus avant</th>
                <th>Apporté</th>
            </tr>
            @foreach($casiers as $casier)
                <tr class="table-row">
                    <td>{{ $casier->type_casier }}</td>
                    <td class="text-right">{{ $casier->dus }}</td>
                    <td class="text-right">{{ $casier->dus_avant }}</td>
                    <td class="text-right">{{ $casier->apportes }}</td>
                </tr>
            @endforeach 
        </table>--}}
        
        <hr>
        <div style="text-align: center;">Merci pour votre achat !</div>

        <div class="button-container">
            <button onclick="printAndDownload()" class="btn btn-success">Imprimer et Télécharger</button>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    function printAndDownload() {
        if (!confirm("Voulez-vous imprimer et télécharger cette facture ?")) return;

        const element = document.getElementById("ticket-content");

        // Attendre que toutes les images (QR code, logos, etc.) soient chargées
        const images = element.querySelectorAll("img");
        const imagePromises = Array.from(images).map((img) => {
            return new Promise((resolve) => {
                if (img.complete) {
                    resolve();
                } else {
                    img.onload = img.onerror = () => resolve();
                }
            });
        });

        Promise.all(imagePromises).then(() => {
            html2pdf()
                .set({
                    margin: 0.3,
                    filename: 'facture_{{ $invoice->id }}.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2, useCORS: true },
                    jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
                })
                .from(element)
                .save()
                .then(() => {
                    // Attendre un petit délai pour garantir la fin de la génération du PDF
                    setTimeout(() => {
                        window.print();
                    }, 500); // 500ms permet au DOM de bien respirer avant impression
                });
        });
    }
</script>

@endsection
