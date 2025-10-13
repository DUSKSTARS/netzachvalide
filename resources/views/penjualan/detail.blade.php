<div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby="modal-detail">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Details de la vente</h4>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-bordered table-detail table-hover">
                    <thead>
                        <th width="5%">#</th>
                        <th>Code</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                    </thead>
                </table>
            </div>
            
            <div class="modal-footer">
                <!-- Bouton Voir Facture -->
                <button class="btn btn-warning btn-flat" onclick="notaKecil('{{ route('transaksi.nota_kecil') }}', 'Nota Kecil')">
                        <i class="fa fa-file-text-o"></i> Facture simple
                    </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
            </div>
            
        </div>
    </div>
</div>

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
