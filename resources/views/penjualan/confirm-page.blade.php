@extends('layouts.master')

@section('title')
    Facture
@endsection

@section('content')

{{-- @php
    $setting = \App\Models\Setting::first();
    $id = Session::get('id_penjualan');
    $invoice = $id ? \App\Models\DgiFacture::find($id) : null;
    $idPenjualan = Session::get('id_penjualan');
@endphp --}}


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
    <div class="ticket">
        <div class="title">{{ strtoupper($setting->nama_perusahaan) }}</div>
        <div>{{ strtoupper($setting->alamat) }}</div>
        <div>Tel: {{ strtoupper($setting->telepon) }}</div>
        <hr>

        @if($invoice)
            {{-- Affichage de la facture DGI existante --}}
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

            <div><strong>Vendeur:</strong> {{ $invoice->operator }}</div>
            <hr>

            <div class="total">Total: {{ number_format($invoice->total - $invoice->tva, 2) }} F CFA</div>
            <div><strong>TVA:</strong> {{ number_format($invoice->tva, 2) }} F CFA</div>
            <div class="total">Total TTC: {{ number_format($invoice->total, 2) }} F CFA</div>
            <hr>

        @else
            {{-- Affichage du brouillon basé sur la vente --}}
            <div><strong>Date:</strong> {{ now()->format('d-m-Y H:i') }}</div>

            <div><strong>Client:</strong> Client Inconnu</div>
            <div><strong>Tel:</strong> Non renseigné</div>
            <hr>

            <p>Aucun détail de facture disponible pour le moment.</p>
            <hr>
        @endif

        <div>Merci pour votre achat !</div>
        <hr>

        <!-- Formulaire de confirmation -->
        <form action="{{ route('penjualan.detail-normailse') }}" method="POST">
            @csrf
            <div class="button-container">
                <button type="submit" class="btn btn-success">Confirmer</button>
                <button type="button" onclick="cancelPrint()" class="btn btn-danger">Annuler</button>
            </div>
        </form>
    </div>
</section>


<script>
    $(document).ready(function() {
        $('#confirmBtn').click(function(e) {
            e.preventDefault();

            if (confirm("Êtes-vous sûr de vouloir confirmer cette facture ?")) {
                $.ajax({
                    url: "{{ route('dgi.facture.confirm') }}",
                    method: "POST",
                    data: {
                        // id_facture: "{{ $invoice->id }}",
                        // id_facture: "{{ $invoice->id ?? '' }}",
                        @if($invoice)
                            id_facture: "{{ $invoice->id }}",
                        @endif
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert("Facture confirmée avec succès !");
                            window.location.href = "{{ route('penjualan.detail-normailse') }}";
                        } else {
                            alert("Une erreur est survenue lors de la confirmation.");
                        }
                    },
                    error: function() {
                        alert("Une erreur est survenue, veuillez réessayer.");
                    }
                });
            }
        });
    });
</script>


@endsection
