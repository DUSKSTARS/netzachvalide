@extends('layouts.master')

@section('title')
    Facture
@endsection

@section('content')

<style>
    .facture {
        width: 210mm;
        min-height: 297mm;
        margin: auto;
        padding: 30px;
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #000;
        background: #fff;
        border: 1px solid #ccc;
    }

    .facture-header, .facture-footer {
        text-align: center;
        margin-bottom: 20px;
    }

    .facture-header h1 {
        margin: 0;
        font-size: 24px;
        text-transform: uppercase;
    }

    .facture-header p {
        margin: 0;
        font-size: 14px;
    }

    .info-client, .info-details {
        margin-bottom: 20px;
    }

    .info-client p, .info-details p {
        margin: 4px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    table th, table td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
    }

    table th {
        background-color: #f2f2f2;
    }

    .footer-section {
        margin-top: 30px;
        display: flex;
        justify-content: space-between;
    }

    .btn {
        padding: 10px 15px;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
        margin-top: 10px;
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
        .facture, .facture * {
            visibility: visible;
        }
        .facture {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none;
        }
        .btn, .footer-section {
            display: none;
        }
    }
</style>

<section class="content">
    <div class="facture">
        <div class="facture-header">
            <h1>{{ strtoupper($setting->nama_perusahaan) }}</h1>
            <p>{{ strtoupper($setting->alamat) }}</p>
            <p>Tél: {{ strtoupper($setting->telepon) }}</p>
        </div>

        <div class="info-client">
            <p><strong>Date :</strong> {{ now()->format('d-m-Y H:i') }}</p>
            <p><strong>Client :</strong> {{ $customer->nama ?? 'Client Passager' }}</p>
            <p><strong>Ifu Client :</strong> {{ $customer->ifuclient ?? '' }}</p>
            <p><strong>Téléphone :</strong> {{ $customer->telepon ?? '' }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($details as $item)
                <tr>
                    <td>
                        [{{ $item['taxGroup'] == "A" ? "A-EX" : $item['taxGroup'] ?? 'N/A' }}] {{ $item['name'] }}<br>
                        <small class="text-muted">{{ $item['categorie'] ?? 'Sans catégorie' }}</small>
                    </td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($item['price'], 2) }}</td>
                    <td>{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="info-details">
            <p><strong>Vendeur :</strong> {{ $operator->name }}</p>
            <p><strong>Code Vendeur :</strong> {{ str_pad($operator->id, 3, '0', STR_PAD_LEFT) }}</p>
        </div>

        <div class="footer-section">
            <a href="{{ url()->previous() }}" class="btn btn-danger">Annuler la Facture</a>
            <form method="POST" action="{{ route('dgi.facture.confirm') }}">
                @csrf
                <button type="submit" class="btn btn-success">Confirmer la Facture</button>
            </form>
        </div>
    </div>
</section>

@endsection
