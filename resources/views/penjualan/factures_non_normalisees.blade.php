@extends('layouts.master')

@section('title')
    Point de vente
@endsection

@push('css')
<style>
    .tampil-bayar {
        font-size: 5em;
        text-align: center;
        height: 100px;
    }

    .tampil-terbilang {
        padding: 10px;
        background: #f0f0f0;
    }

    .table-penjualan tbody tr:last-child {
        display: none;
    }

    @media(max-width: 768px) {
        .tampil-bayar {
            font-size: 3em;
            height: 70px;
            padding-top: 5px;
        }
    }
</style>
@endpush

@section('content')

    <div class="table-responsive">
        <h3><i class="fas fa-file-invoice"></i> Factures non normalisées (sans dette et avec client)</h3>

        <table class="table table-striped table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Nom du client</th>
                    <th>Total articles</th>
                    <th>Total facture (Rp)</th>
                    <th>Réduction</th>
                    <th>Payé</th>
                    <th>Donné</th>
                    <th>Reste à payer</th>
                    <th>Facture normalisée</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualans as $penjualan)
                    <tr id="penjualan-{{ $penjualan->id_penjualan }}" data-id="{{ $penjualan->id_penjualan }}">
                        <td>{{ $penjualan->id_penjualan }}</td>
                        <td>{{ $penjualan->member->nama ?? 'Client Passager' }}</td>
                        <td>{{ $penjualan->total_item }}</td>
                        <td>{{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $penjualan->diskon ?? 0 }}</td>
                        <td>{{ number_format($penjualan->bayar, 0, ',', '.') }}</td>
                        <td>{{ number_format($penjualan->diterima, 0, ',', '.') }}</td>
                        <td>{{ number_format($penjualan->sisa_hutang, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $penjualan->facture_normaliser ? 'success' : 'danger' }}">
                                {{ $penjualan->facture_normaliser ? 'Oui' : 'Non' }}
                            </span>
                        </td>
                        <td>{{ $penjualan->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <form action="{{route('dgi.facture.preview')}}" method="POST">
                                @csrf
                                <td>
                                    <button type="submit" class="btn btn-danger btn-flat"><i class="fa fa-download"></i></button>
                                            <!-- Ajout de l'id_penjualan dans un champ caché -->
                                    <input type="hidden" name="id_penjualan" value="{{ $penjualan->id_penjualan }}">
                                </td>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center">Aucune facture trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
            
        </table>

    </div>

@endsection
