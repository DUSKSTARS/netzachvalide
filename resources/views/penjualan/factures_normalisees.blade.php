@extends('layouts.master')

@section('title', 'Factures normalisées')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="table-responsive">
    <h3><i class="fa fa-file-text-o"></i> Factures normalisées</h3>

    <table class="table table-striped table-bordered mt-3">
        <thead class="thead-dark">
            <tr>
                <th>Id</th>
                <th>Nom du client</th>
                <th>Total articles</th>
                <th>Total facture (Rp)</th>
                <th>Payé</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penjualans as $penjualan)
                <tr>
                    <td>{{ $penjualan->id_penjualan ?? $penjualan->id }}</td>
                    <td>{{ $penjualan->nom_client ?? 'N/A' }}</td>
                    <td>{{ $penjualan->id }}</td>
                    <td>{{ number_format($penjualan->total, 0, ',', '.') }}</td>
                    <td>{{ number_format($penjualan->totalHt, 0, ',', '.') }}</td>
                    <td>{{ $penjualan->created_at ? \Carbon\Carbon::parse($penjualan->created_at)->format('Y/m/d H:i') : '' }}</td>
                    <td>
                        <!-- Bouton pour ouvrir le modal avec Bootstrap 3 -->
                        <button type="button" class="btn btn-info btn-sm" 
                                data-toggle="modal" 
                                data-target="#factureModal{{ $penjualan->id_penjualan }}">
                            Voir
                        </button>
                        <!-- Lien pour générer la facture d'avoir -->
                        <a href="{{ route('generer.factureAvoir', $penjualan->id_penjualan ?? $penjualan->id) }}" class="btn btn-primary">
                            Générer facture d'avoir
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Aucune facture normalisée trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Modals en dehors de la table -->
    @foreach ($penjualans as $penjualan)
        <div class="modal fade" id="factureModal{{ $penjualan->id_penjualan }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <!-- Bouton de fermeture pour Bootstrap 3 -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">Facture #{{ $penjualan->id_penjualan }}</h4>
                    </div>
                    <div class="modal-body">
                        <div class="text-center">
                            <h3>{{ strtoupper($setting->nama_perusahaan) }}</h3>
                            <p>{{ strtoupper($setting->alamat) }}</p>
                        </div>
                        <hr>
                        <p>QR Code :</p>
<div class="qrcode" style="text-align: center;">
    <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode($penjualan->dgi_facture->qr_code ?? '#') }}&size=150x150" alt="QR Code">
</div>
                        
                        <p class="text-center">-----------------------------------</p>
<p>Code MeCeF: {{ $penjualan->dgi_facture->code_MeCeF_DGI ?? 'N/A' }}</p>
<p>NIM: {{ $penjualan->dgi_facture->nim ?? 'N/A' }}</p>
<p>Counters: {{ $penjualan->dgi_facture->counters ?? 'N/A' }}</p>
<p class="text-center">-----------------------------------</p>

                        <p>No: {{ str_pad($penjualan->id_penjualan, 10, '0', STR_PAD_LEFT) }}</p>
                        <p>Date: {{ $penjualan->created_at ? \Carbon\Carbon::parse($penjualan->created_at)->format('d-m-Y H:i') : '' }}</p>
                        <p>Client: {{ $penjualan->nom_client ?? 'Client Passager' }}</p>
                        <p class="text-center">===================================</p>

                        @php
                            $details = \App\Models\PenjualanDetail::with('produk')
                                        ->where('id_penjualan', $penjualan->id_penjualan)
                                        ->get();
                        @endphp

                        <table class="table table-borderless">
                            @foreach ($details as $item)
                                <tr>
                                    <td colspan="3">{{ $item->produk->nama_produk }}</td>
                                </tr>
                                <tr>
                                    <td>{{ $item->jumlah }} x {{ number_format($item->produk->harga_jual, 0, ',', '.') }}</td>
                                    <td></td>
                                    <td class="text-right">{{ number_format($item->jumlah * $item->produk->harga_jual, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </table>

                        <p class="text-center">-----------------------------------</p>

                        <table class="table">
                            <tr>
                                <td>Total:</td>
                                <td class="text-right">{{ number_format($penjualan->total, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Articles:</td>
                                <td class="text-right">{{ $penjualan->tva }}</td>
                            </tr>
                            <tr>
                                <td>Réduction:</td>
                                <td class="text-right">{{ number_format($penjualan->diskon ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Payé:</td>
                                <td class="text-right">{{ number_format($penjualan->total, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Donné:</td>
                                <td class="text-right">{{ number_format($penjualan->total, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Rendu:</td>
                                <td class="text-right">{{ number_format($penjualan->total - $penjualan->total, 0, ',', '.') }}</td>
                            </tr>
                        </table>

                        <p class="text-center">===================================</p>
                        <p class="text-center">-- MERCI --</p>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection

@section('scripts')
<!-- Bootstrap JS pour AdminLTE 2 (Bootstrap 3) -->
<script src="{{ asset('AdminLTE-2/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
@endsection
