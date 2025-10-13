@extends('layouts.master')

@section('title')
    Facture d'avoir
@endsection

@section('content')
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@php
    $setting = \App\Models\Setting::first();
@endphp

<section class="content">
    <div class="ticket" id="ticket-content">
        <div class="ticket-header">
            <div class="company-info">
                <div class="title">{{ strtoupper($setting->nama_perusahaan) }}</div>
                <div>{{ strtoupper($setting->alamat) }}</div>
                <div>Tel: {{ strtoupper($setting->telepon) }}</div>
                <div><strong>Date:</strong> {{ $factureAvoir->date_time }}</div>
                <div><strong>Client:</strong> {{ $factureAvoir->nom_client }}</div>
                <div><strong>Code MeCeF:</strong> {{ $factureAvoir->code_MeCeF_DGI ?? 'N/A' }}</div>
            </div>

            <!-- Qr code -->
            {{-- 
                @if(!empty($factureAvoir->qr_code))
                    <div class="qrcode">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ $factureAvoir->qr_code }}" alt="QR Code">
                    </div>
                @endif
            --}}
        </div>
        <hr>

        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Qté</th>
                    <th>PU</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($details as $item)
                    <tr>
                        <td>[{{ $item['taxGroup'] == "A" ? "A-EX" : $item['taxGroup'] ?? 'N/A' }}] {{ $item['name'] }}</td>
                        <td>{{ $item['categorie'] ?? 'Sans catégorie' }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'], 2) }}</td>
                        <td>{{ number_format($item['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <p><strong>Total HT:</strong> {{ number_format($factureAvoir->totalHt, 2) }} F CFA</p>
            <p><strong>TVA:</strong> {{ number_format($factureAvoir->tva, 2) }} F CFA</p>
            <p><strong>Total TTC:</strong> {{ number_format($factureAvoir->total, 2) }} F CFA</p>
        </div>

        <div class="actions">
            <!-- Bouton pour annuler la facture -->
            <div class="button-container">
                <a href="{{ url()->previous() }}"><button type="submit" class="btn btn-danger">Annuler Facture</button></a>
            </div>

            @if(isset($confirmable) && $confirmable)
            <!-- lien : {{ route('confirmer.factureAvoir', $factureAvoir->id) }} 
            {{ route('confirm.factureAvoir', ['uid' => $factureAvoir->uid, 'facture_id' => $factureAvoir->id]) }} 
            -->
            @php 
                //dd($response);
            @endphp
                <form action="{{ route('confirm.factureAvoir', $factureAvoir->id) }}" method="POST">
                    @csrf

                    {{-- encoder en base64 --}}
                    <input type="hidden" name="factureAvoir" value="{{ base64_encode(json_encode($factureAvoir)) }}">
                    <input type="hidden" name="details" value="{{ base64_encode(json_encode($details)) }}">
                    <input type="hidden" name="response" value="{{ base64_encode(json_encode($response)) }}">
                    <div class="button-container">
                        <button type="submit" class="btn btn-success">Confirmer DGI</button>
                    </div>
                </form>
            @endif
        </div>

        <hr>
        <div style="text-align: center;">Merci pour votre achat !</div>
        
        <!-- Bouton pour imprimer et télécharger -->
         {{--
        <div class="button-container">
            <button onclick="printAndDownload()" class="btn btn-success">Imprimer et Télécharger</button>
        </div>
        --}}
        
    </div>
</section>

<style>
    /* Copier exactement le CSS de ton ticket original */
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
    .ticket-header .company-info {
        flex: 1;
    }
    .ticket-header .qrcode {
        width: 120px;
        height: 120px;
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

    .actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 15px;
    }
    .actions form {
        margin: 0;
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function printAndDownload() {
    if (!confirm("Voulez-vous imprimer et télécharger cette facture ?")) return;

    const element = document.getElementById("ticket-content");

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
                filename: 'facture_avoir_{{ $factureAvoir->id }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            })
            .from(element)
            .save()
            .then(() => {
                setTimeout(() => {
                    window.print();
                }, 500);
            });
    });
}
</script>

@endsection
