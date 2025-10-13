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

@section('breadcrumb')
    @parent
    <li class="active">Point de vente</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="box-body">

                <form class="form-produk">
                    @csrf
                    <div class="form-group row">
                        <label for="kode_produk" class="col-lg-2">Code Produit</label>
                        <div class="col-lg-5">
                            <div class="input-group">
                                <input type="hidden" name="id_penjualan" id="id_penjualan" value="{{ $id_penjualan }}">
                                <input type="hidden" name="id_produk" id="id_produk">
                                <input type="text" class="form-control" name="kode_produk" id="kode_produk">
                                <span class="input-group-btn">
                                    <button onclick="tampilProduk()" class="btn btn-success btn-flat" type="button"><i class="fa fa-search-plus"></i></button>
                                </span>
                                
                            </div>
                        </div>
                    </div>
                </form>

                <table class="table table-striped table-bordered table-penjualan">
                    <thead>
                        <th width="5%">#</th>
                        <th>Code</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th width="15%">Quantité</th>
                        <th>Remise</th>
                        <th>Montant</th>
                        <th width="15%"><i class="fa fa-cog"></i> Action</th>
                    </thead>
                </table>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="tampil-bayar bg-primary"></div>
                        <div class="tampil-terbilang"></div>
                    </div>
                    <div class="col-lg-4">
                        <form action="{{ route('transaksi.simpan') }}" class="form-penjualan" method="post">
                            @csrf
                            <input type="hidden" name="id_penjualan" value="{{ $id_penjualan }}">
                            <input type="hidden" name="total" id="total">
                            <input type="hidden" name="total_item" id="total_item">
                            <input type="hidden" name="bayar" id="bayar">
                            <input type="hidden" name="id_member" id="id_member" value="{{ $memberSelected->id_member }}">

                            <div class="form-group row">
                                <label for="totalrp" class="col-lg-2 control-label">Total</label>
                                <div class="col-lg-8">
                                    <input type="text" id="totalrp" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="kode_member" class="col-lg-2 control-label">Client</label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="kode_member" value="{{ $memberSelected->kode_member }}">
                                        <span class="input-group-btn">
                                            <button onclick="tampilMember()" class="btn btn-success btn-flat" type="button" aria-label="Rechercher un client">
                                                <i class="fa fa-search-plus"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="diskon" class="col-lg-2 control-label">Remise</label>
                                <div class="col-lg-8">
                                    <input type="number" name="diskon" id="diskon" class="form-control"
                                        value="{{ ! empty($memberSelected->id_member) ? $diskon : 0 }}"
                                    min="0" step="0.5">
                                    
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="bayar" class="col-lg-2 control-label">Total</label>
                                <div class="col-lg-8">
                                    <input type="text" id="bayarrp" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="diterima" class="col-lg-2 control-label">Reçu</label>
                                <div class="col-lg-8">
                                    <!--<input type="number" id="diterima" class="form-control" name="diterima" value="{{ $penjualan->diterima ?? '' }}" required>-->
                                    <input type="number" id="diterima" class="form-control" name="diterima" value="{{ $penjualan->diterima ?? '' }}" required min="0.01" step="0.01" placeholder="Entrer le montant reçu ( > 0 )">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="kembali" class="col-lg-2 control-label">Reliquat</label>
                                <div class="col-lg-8">
                                    <input type="text" id="kembali" name="kembali" class="form-control" value="0" readonly>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <!--<button type="submit" class="btn btn-success btn-sm btn-flat pull-right btn-simpan"><i class="fa fa-floppy-o"></i> Sauvegarder</button>-->
                <!-- spinner shown pendant les calculs / requêtes -->
                <span id="calc-spinner" class="calc-spinner" style="display:none" aria-hidden="true"></span>
                <button type="submit" id="btnSave" class="btn btn-success btn-sm btn-flat pull-right btn-simpan"><i class="fa fa-floppy-o"></i> Sauvegarder</button>
            </div>
        </div>
    </div>
</div>

@includeIf('penjualan_detail.produk')
@includeIf('penjualan_detail.member')
@endsection

@push('scripts')
<script>
    let table, table2;

    $(function () {
        $('body').addClass('sidebar-collapse');

        table = $('.table-penjualan').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            ajax: {
                url: '{{ route('transaksi.data', $id_penjualan) }}',
            },
            columns: [
                {data: 'DT_RowIndex', searchable: false, sortable: false},
                {data: 'kode_produk'},
                {data: 'nama_produk'},
                {data: 'harga_jual'},
                {data: 'jumlah'},
                {data: 'diskon'},
                {data: 'subtotal'},
                {data: 'aksi', searchable: false, sortable: false},
            ],
            dom: 'Brt',
            bSort: false,
            paginate: false
        })
        .on('draw.dt', function () {
            loadForm($('#diskon').val());
            setTimeout(() => {
                $('#diterima').trigger('input');
            }, 300);
        });
        table2 = $('.table-produk').DataTable();

        $(document).on('input', '.quantity', function () {
            /*let id = $(this).data('id');
            let jumlah = parseInt($(this).val());

            if (jumlah < 1) {
                $(this).val(1);
                alert('Le nombre doit être supérieur à 1');
                return;
            }
            if (jumlah > 10000) {
                $(this).val(10000);
                alert('le nombre ne peut pas excéder 10000');
                return;
            }

            $.post(`{{ url('/transaksi') }}/${id}`, {
                    '_token': $('[name=csrf-token]').attr('content'),
                    '_method': 'put',
                    'jumlah': jumlah
                })
                .done(response => {
                    $(this).on('mouseout', function () {
                        table.ajax.reload(() => loadForm($('#diskon').val()));
                    });
                })
                .fail(errors => {
                    alert('Donnée invalide');
                    return;
                });
            */
            const $input = $(this);
            const id = $input.data('id');
            // accept comma as decimal separator for convenience, then parse
            let valStr = String($input.val()).replace(',', '.').trim();
            let jumlah = parseFloat(valStr);
            if (isNaN(jumlah)) {
                jumlah = 0.01; // minimal sensible default
            }
            // enforce min and max
            const MIN_QTY = 1;
            const MAX_QTY = 10000;
            if (jumlah < MIN_QTY) {
                jumlah = MIN_QTY;
                alert('La quantité doit être supérieur à 1');
                //return;
            }
            if (jumlah > MAX_QTY) {
                jumlah = MAX_QTY;
                alert('La quantité ne peut excéder 10000');
                //return;
            }

            // update the input value to normalized number (preserve decimals)
            // keep up to 4 decimals to avoid floating precision issues
            //$input.val(Math.round((jumlah + Number.EPSILON) * 10000) / 10000);
            $.post(`{{ url('/transaksi') }}/${id}`, {
                    '_token': $('[name=csrf-token]').attr('content'),
                    '_method': 'put',
                    'jumlah': jumlah
                })
                .done(response => {
                    // reload immediately and recalc form totals
                    table.ajax.reload(() => loadForm($('#diskon').val()));
                })
                .fail(errors => {
                    alert('Donnée invalide');
                    return;
                });
        });

        $(document).on('input', '#diskon', function () {
            if ($(this).val() == "") {
                $(this).val(0).select();
            }

            loadForm($(this).val());
        });

        /*$('#diterima').on('input', function () {
            if ($(this).val() == "") {
                $(this).val(0).select();
            }

            loadForm($('#diskon').val(), $(this).val());
        }).focus(function () {
            $(this).select();
        });*/

        $('#diterima').on('input', function () {
            // allow empty while typing; normalize comma to dot
            let raw = String($(this).val()).replace(',', '.').trim();
            if (raw === '') {
                // pass 0 to loadForm so server treats as no payment entered
                loadForm($('#diskon').val(), 0);
                return;
            }
            let num = parseFloat(raw);
            if (isNaN(num)) {
                loadForm($('#diskon').val(), 0);
                return;
            }
            // don't force immediate correction here; enforce min on save
            loadForm($('#diskon').val(), num);
        }).focus(function () {
            $(this).select();
        });

        $('.btn-simpan').on('click', function () {
            /*$('.form-penjualan').submit();
            const form = document.querySelector('.form-penjualan');
            if (!form) return;
            // use reportValidity to show native validation UI (including required on #diterima)
            if (typeof form.reportValidity === 'function') {
                if (form.reportValidity()) {
                    // requestSubmit preserves normal behavior and triggers submit handlers
                    if (typeof form.requestSubmit === 'function') form.requestSubmit();
                    else form.submit();
                }
            } else {
                // fallback: checkValidity + focus the missing field
                if (form.checkValidity()) {
                    form.submit();
                } else {
                    const diterima = form.querySelector('#diterima');
                    if (diterima && (diterima.value === '' || isNaN(parseFloat(diterima.value)))) {
                        diterima.focus();
                    }
                    // show minimal feedback
                    alert('Veuillez renseigner le champ Reçu.');
                }
            }*/
            const form = document.querySelector('.form-penjualan');
            if (!form) return;
            // validate #diterima > 0
            const diterimaInput = form.querySelector('#diterima');
            const diterimaVal = diterimaInput ? String(diterimaInput.value).replace(',', '.').trim() : '';
            const diterimaNum = diterimaVal === '' ? 0 : parseFloat(diterimaVal);
            if (isNaN(diterimaNum) || diterimaNum <= 0) {
                if (diterimaInput) {
                    diterimaInput.focus();
                    diterimaInput.select();
                }
                alert('Le montant reçu doit être supérieur à zéro.');
                return;
            }
            // use reportValidity to show native validation UI
            if (typeof form.reportValidity === 'function') {
                if (form.reportValidity()) {
                    if (typeof form.requestSubmit === 'function') form.requestSubmit();
                    else form.submit();
                }
            } else {
                if (form.checkValidity()) {
                    form.submit();
                } else {
                    alert('Veuillez corriger les champs requis.');
                }
            }
        });
    });

    function tampilProduk() {
        $('#modal-produk').modal('show');
    }

    function hideProduk() {
        $('#modal-produk').modal('hide');
    }

    function pilihProduk(id, kode) {
        $('#id_produk').val(id);
        $('#kode_produk').val(kode);
        hideProduk();
        tambahProduk();
    }

    function tambahProduk() {
        $.post('{{ route('transaksi.store') }}', $('.form-produk').serialize())
            .done(response => {
                $('#kode_produk').focus();
                table.ajax.reload(() => loadForm($('#diskon').val()));
            })
            .fail(errors => {
                alert('Unable to save data');
                return;
            });
    }

    function tampilMember() {
        $('#modal-member').modal('show');
    }

    function pilihMember(id, kode) {
        $('#id_member').val(id);
        $('#kode_member').val(kode);
        $('#diskon').val('{{ $diskon }}');
        loadForm($('#diskon').val());
        //$('#diterima').val(0).focus().select();
        $('#diterima').val('').focus().select();
        hideMember();
    }

    function hideMember() {
        $('#modal-member').modal('hide');
    }

    function deleteData(url) {
        if (confirm('Are you sure you want to delete selected data?')) {
            $.post(url, {
                    '_token': $('[name=csrf-token]').attr('content'),
                    '_method': 'delete'
                })
                .done((response) => {
                    table.ajax.reload(() => loadForm($('#diskon').val()));
                })
                .fail((errors) => {
                    alert('Unable to delete data');
                    return;
                });
        }
    }

    function loadForm(diskon = 0, diterima = 0) {
        $('#total').val($('.total').text());
        $('#total_item').val($('.total_item').text());

        $.get(`{{ url('/transaksi/loadform') }}/${diskon}/${$('.total').text()}/${diterima}`)
            .done(response => {
                $('#totalrp').val('X0F '+ response.totalrp);
                $('#bayarrp').val('X0F '+ response.bayarrp);
                $('#bayar').val(response.bayar);
                $('.tampil-bayar').text('Total: X0F '+ response.bayarrp);
                // $('.tampil-terbilang').text(response.terbilang);

                $('#kembali').val('X0F'+ response.kembalirp);
                if ($('#diterima').val() != 0) {
                    $('.tampil-bayar').text('Reliquat: X0F '+ response.kembalirp);
                    // $('.tampil-terbilang').text(response.kembali_terbilang);
                }
            })
            .fail(errors => {
                alert('Unable to display data');
                return;
            })
    }
</script>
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

    /* Style pour rendre le modal scrollable */
    .modal-body {
        max-height: 400px;
        overflow-y: auto;
    }
</style>
@endpush

{{--la désactivation du bouton savegarder lors d'un processus--}}
@push('scripts')
<script>
    $(function(){
        const $btn = $('.btn-simpan');
        const $spinner = $('#calc-spinner');

        // garde l'ancienne logique qui active seulement si total présent
        function toggleSave(){
            /*if ($('#total').val() && !isNaN(parseFloat($('#bayar').val() || $('#total').val()))) {
                $btn.prop('disabled', false);
            } else {
                $btn.prop('disabled', true);
            }*/
            /*const hasTotal = $('#total').val() && !isNaN(parseFloat($('#total').val()));
            const hasBayar = ($('#bayar').val() !== undefined) && !isNaN(parseFloat($('#bayar').val() || $('#total').val()));
            const hasDiterima = $('#diterima').val() !== '' && !isNaN(parseFloat($('#diterima').val()));
            if (hasTotal && hasBayar && hasDiterima) {
                $btn.prop('disabled', false);
            } else {
                $btn.prop('disabled', true);
            }*/
            const hasTotal = $('#total').val() && !isNaN(parseFloat($('#total').val()));
            const hasBayar = ($('#bayar').val() !== undefined) && !isNaN(parseFloat($('#bayar').val() || $('#total').val()));
            const diterimaRaw = String($('#diterima').val() || '').replace(',', '.').trim();
            const diterimaNum = diterimaRaw === '' ? 0 : parseFloat(diterimaRaw);
            const hasDiterima = !isNaN(diterimaNum) && diterimaNum > 0;
            $btn.prop('disabled', !(hasTotal && hasBayar && hasDiterima));
        }

        // initialement désactivé jusqu'au premier calcul
        $btn.prop('disabled', true);

        // Désactive pendant toute requête AJAX (loadForm, qty update, tambahProduk, dettes, etc.)
        $(document).on('ajaxStart', function(){
            $btn.prop('disabled', true)
                .data('orig-text', $btn.text())
                .addClass('btn-saving')
                .text('Calcul en cours...');
            $spinner.show();
        });

        // Réactive après que toutes les requêtes AJAX sont terminées, puis réévalue toggleSave
        $(document).on('ajaxStop', function(){
            $btn.removeClass('btn-saving')
                .text($btn.data('orig-text') || 'Sauvegarder');
            $spinner.hide();
            toggleSave();
        });

        // Désactive immédiatement au submit pour éviter double-submit et affiche spinner
        $('.form-penjualan').on('submit', function(){
            $btn.prop('disabled', true).text('Enregistrement...');
            $spinner.show();
        });

        // Réévaluer l'état du bouton sur changements locaux
        $(document).on('input change', '#total, #bayar, #diterima', toggleSave);
    });
</script>
@endpush