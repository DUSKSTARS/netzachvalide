@extends('layouts.master')

@section('title')
    Facture
@endsection

@section('content')

<style>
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
</style>



<section class="content">
    <div class="ticket" style="max-width: 500px; margin: auto; font-family: Arial, sans-serif;">
        <div class="title" style="text-align: center; font-size: 20px; font-weight: bold;">
            {{ strtoupper($setting->nama_perusahaan) }}
        </div>
        <div style="text-align: center;">{{ strtoupper($setting->alamat) }}</div>
        <div style="text-align: center;">Tel: {{ strtoupper($setting->telepon) }}</div>
        <hr>

        <div><strong>Date:</strong> {{ $invoice->date_time }}</div>
        <div><strong>Client:</strong> {{ $invoice->nom_client }}</div>
        <div><strong>Tel:</strong> {{ $invoice->numero_client }}</div>
        <hr>

        <table style="width: 100%;">
            <thead>
                <tr style="border-bottom: 1px solid #000;">
                    <th style="text-align: left;">Produit</th>
                    <th style="text-align: center;">Qté</th>
                    <th style="text-align: right;">PU</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($details as $item)
                    <tr>
                        <td>{{ $item->nom_produit }}</td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">{{ number_format($item->price, 2) }}</td>
                        <td style="text-align: right;">{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <hr>

        <div><strong>Code MECeF:</strong> {{ $invoice->code_MeCeF_DGI }}</div>
        <div><strong>NIM:</strong> {{ $invoice->nim }}</div>
        <div><strong>Compteur:</strong> {{ $invoice->counters }}</div>
        <div><strong>Vendeur:</strong> {{ $invoice->operator }}</div>
        <hr>

        <div class="total"><strong>Total HT:</strong> {{ number_format($invoice->totalHt, 2) }} F CFA</div>
        <div><strong>TVA:</strong> {{ number_format($invoice->tva, 2) }} F CFA</div>
        <div class="total"><strong>Total TTC:</strong> {{ number_format($invoice->total, 2) }} F CFA</div>
        <hr>

        @if(!empty($invoice->qr_code))
            <div class="qrcode" style="text-align: center;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode($invoice->qr_code) }}&size=150x150" alt="QR Code">
            </div>
            <hr>
        @endif

        <div style="text-align: center;">Merci pour votre achat !</div>
        <hr>

        <div style="text-align: center;">
            <button onclick="window.print()" class="btn btn-success">Imprimer</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-danger">Retour</a>
        </div>
    </div>
</section>



@endsection
