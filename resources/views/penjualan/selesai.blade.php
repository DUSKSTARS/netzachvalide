@extends('layouts.master')

@section('title')
    Les Transactions
@endsection

@section('breadcrumb')
    @parent
    <li class="active">Les Transactions</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="box-body">
                <div class="alert alert-success alert-dismissible">
                    <i class="fa fa-check icon"></i>
                    Transaction éffectuée avec succès.
                </div>
            </div>
            <div class="box-footer d-flex justify-content-between">
                @if ($setting->tipe_nota == 1)
                    <button class="btn btn-warning btn-flat" onclick="notaKecil('{{ route('transaksi.nota_kecil') }}', 'Nota Kecil')">
                        <i class="fa fa-file-text-o"></i> Facture simple
                    </button>
                @else
                    <button class="btn btn-warning btn-flat" onclick="notaBesar('{{ route('transaksi.nota_besar') }}', 'Nota PDF')">
                        <i class="fa fa-file-pdf-o"></i> Facture simple
                    </button>
                @endif

                <!-- Bouton Facture Normalisée qui ouvre un modal -->
                {{-- <form action="{{route('penjualan.factures_non_normalisees')}}" method="POST">
                    @csrf --}}
                    {{-- <button type="submit" href="" class="btn btn-danger btn-flat">Facture Normalisé</button> --}}
                    <a href="{{route('penjualan.factures_non_normalisees')}}" class="btn btn-danger btn-flat">Facture Normalisé</a>
                {{-- </form> --}}

                <a href="{{ route('transaksi.baru') }}" class="btn btn-primary btn-flat">
                    <i class="fa fa-plus"></i> Nouvelle Transaction
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour Facture Normalisée -->
<!--<div class="modal fade" id="factureModal" tabindex="-1" role="dialog" aria-labelledby="factureModalLabel" aria-hidden="true">-->
<!--    <div class="modal-dialog" role="document">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--                <h5 class="modal-title" id="factureModalLabel">Facture Normalisée</h5>-->
<!--                <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
<!--                    <span aria-hidden="true">&times;</span>-->
<!--                </button>-->
<!--            </div>-->
<!--            <div class="modal-body">-->
<!--                <p>La Facture Normalisée est disponible sur demande. Veuillez contacter le service pour plus d'informations.</p>-->
<!--            </div>-->
<!--            <div class="modal-footer">-->
<!--                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
@endsection

@push('scripts')
<script>
    // Supprimer les cookies de hauteur de fenêtre
    document.cookie = "innerHeight=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";

    function notaKecil(url, title) {
        popupCenter(url, title, 625, 500);
    }

    function notaBesar(url, title) {
        popupCenter(url, title, 900, 675);
    }

    function popupCenter(url, title, w, h) {
        const dualScreenLeft = window.screenLeft !== undefined ? window.screenLeft : window.screenX;
        const dualScreenTop  = window.screenTop !== undefined ? window.screenTop : window.screenY;

        const width  = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
        const height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;

        const systemZoom = width / window.screen.availWidth;
        const left       = (width - w) / 2 / systemZoom + dualScreenLeft;
        const top        = (height - h) / 2 / systemZoom + dualScreenTop;
        const newWindow  = window.open(url, title, `
            scrollbars=yes, width=${w / systemZoom}, height=${h / systemZoom}, top=${top}, left=${left}
        `);

        if (window.focus) newWindow.focus();
    }
</script>
@endpush
