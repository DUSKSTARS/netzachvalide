@extends('layouts.master')

@section('title')
    Facture
@endsection

@section('content')

@php
    $setting = \App\Models\Setting::first();
    $id = Session::get('id_dgi_facture');
    $invoice = \App\Models\DgiFacture::where('id', $id)->first();
    $details = \Illuminate\Support\Facades\DB::table('dgi_facture_details')
                ->where('dgi_facture_id', $invoice->id)
                ->get();
@endphp

<style>
    .ticket {
        width: 70mm;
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

    /* .ticket table {
        width: 100%;
        text-align: left;
    }

    .ticket table th, .ticket table td {
        font-size: 12px;
        padding: 2px;
    } */

    .ticket table {
    table-layout: fixed;
    word-wrap: break-word;
    }

    .ticket table th,
    .ticket table td {
        font-size: 12px;
        padding: 2px;
        word-break: break-word;
    }

    .ticket table td:nth-child(3), /* PU */
    .ticket table td:nth-child(4)  /* Total */
    {
        text-align: right;
        max-width: 50px; /* ajuste si nécessaire */
        overflow-wrap: break-word;
        white-space: normal;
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

    /*@media print {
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
            display: none; // Cacher les boutons à l'impression
        }
    }*/
    
    @media print {
        @page {
            size: 80mm auto; /* ou size: 80mm 200mm si tu veux hauteur fixe */
            margin: 0; /* réduire marges si imprimante thermique */
        }

        html, body {
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff;
        }

        .ticket {
            /* ne pas forcer une hauteur fixe */
            height: auto !important;
            max-height: none !important;
            overflow: visible !important;
            page-break-inside: auto !important;
            break-inside: auto !important;
        }

        /* permettre la coupure raisonnable des lignes/éléments longs */
        .ticket * {
            page-break-inside: avoid; /* garder petits blocs ensemble */
            break-inside: avoid;
        }

        table, thead, tbody, tr, td, th {
            page-break-inside: auto !important;
            break-inside: auto !important;
            word-break: break-word;
        }

        img, .qrcode img {
            max-width: 100% !important;
            height: auto !important;
        }

        /* cacher les éléments non désirés */
        .no-print, button, .btn, .main-footer { display: none !important; }
    }
</style>

<section class="content">
    <div class="ticket">
        <div class="title">{{ strtoupper($setting->nama_perusahaan) }}</div>
        <div>{{ strtoupper($setting->alamat) }}</div>
        <div><strong>{{ strtoupper($setting->ifu) }}</strong></div>
        <div><strong>{{ strtoupper($setting->rccm) }}</strong></div>
        <div>Tel: {{ strtoupper($setting->telepon) }}</div>

        <hr>

        <!--<div><strong>Date:</strong> {{ date('d-m-Y H:i') }}</div>-->
        <div><strong>Date:</strong> {{ $invoice->date_time }}</div>
        <div><strong>Client:</strong> {{ $invoice->nom_client }}</div>
        <div><strong>Ifu Client:</strong> {{ $invoice->ifuclient }}</div>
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
                        <td>
                            [{{ $item->taxGroup == "A" ? "A-EX" : $item->taxGroup ?? 'N/A' }}]  {{ $item->nom_produit }} <br>
                            <small class="text-muted">{{ $item->categorie ?? 'Sans catégorie' }}</small>
                        </td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <hr>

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
                <p><strong>Total HT [B] 18% :</strong> {{ number_format($sumB - $invoice->tva, 2) }} F CFA</p>
                <p><strong>Total TVA [B] 18% :</strong> {{ number_format($invoice->tva, 2) }} F CFA</p>
            @endif
            @if($hasA)
                <p><strong>EXONERES :</strong> {{ number_format($sumA, 2) }} F CFA</p>
            @endif

            <p><strong>TOTAL :</strong> {{ number_format($invoice->total, 2) }} F CFA</p>
        </div>

        {{--<div class="total">Total: {{ number_format($invoice->total - $invoice->tva, 2) }} F CFA</div>
        <div><strong>TVA:</strong> {{ number_format($invoice->tva, 2) }} F CFA</div>
        <div class="total">Total TTC: {{ number_format($invoice->total, 2) }} F CFA</div>--}}
        <hr>

        <div><strong>Code MECeF:</strong> {{ $invoice->code_MeCeF_DGI }}</div>
        <div><strong>NIM:</strong> {{ $invoice->nim }}</div>
        <div><strong>Counters:</strong> {{ $invoice->counters }}</div>
        <div><strong>Vendeur:</strong> {{ $invoice->operator }}</div>
        <div><strong>Code Vendeur:</strong> {{ $invoice->code_vendeur }}</div>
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
            <button id="btnConfirm" class="btn btn-success">Confirmer</button>
            <button id="btnCancel" class="btn btn-danger">Annuler</button>
        </div>
    </div>
</section>

<script>
    /*function confirmPrint() {
        if (confirm("Voulez-vous vraiment imprimer la facture ?")) {
            window.print();
        }
    }

    function cancelPrint() {
        window.history.back(); // Retourner à la page précédente
    }*/
    document.addEventListener('DOMContentLoaded', () => {
        const confirmBtn = document.getElementById('btnConfirm');
        const cancelBtn = document.getElementById('btnCancel');

        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => {
            const message = "Voulez-vous vraiment imprimer la facture ?"; // replace with __('...') for i18n if needed
            if (window.confirm(message)) {
                // prevent double-clicks
                confirmBtn.disabled = true;
                try {
                window.print();
                } finally {
                // re-enable after a short delay (some browsers keep the page blocked while print is open)
                setTimeout(() => { confirmBtn.disabled = false; }, 1000);
                }
            }
            });
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
            history.back();
            });
        }
    });
</script>

@endsection
