@extends('layouts.master')

@section('title')
    Liste des Produits
@endsection

@section('breadcrumb')
    @parent
    <li class="active">Liste des Produits</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="box-header with-border">
                <div class="btn-group">
                    <button onclick="addForm('{{ route('produk.store') }}')" class="btn btn-success  btn-flat"><i class="fa fa-plus-circle"></i> Ajouter un Nouveau Produit</button>
                    <button onclick="deleteSelected('{{ route('produk.delete_selected') }}')" class="btn btn-danger  btn-flat"><i class="fa fa-trash"></i> Supprimer</button>
                    <button onclick="cetakBarcode('{{ route('produk.cetak_barcode') }}')" class="btn btn-warning  btn-flat"><i class="fa fa-barcode"></i> Imprimer le Code-barres</button>
                </div>
            </div>
            <div class="box-body table-responsive">
                <form action="" method="post" class="form-produk">
                    @csrf
                    <table class="table table-stiped table-bordered table-hover">
                        <thead>
                            <th width="8%">
                                <input type="checkbox" name="select_all" id="select_all"><span>  Copies</span>
                            </th>
                            <th width="5%">#</th>
                            <th>Code</th>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <!--<th>Marque</th>-->
                            <th>Prix d'Achat</th>
                            <th>Prix de Vente</th>
                            <th>Remise</th>
                            <th>Stock</th>
                            <th>Taxe</th>
                            <th width="15%"><i class="fa fa-cog"></i> Action</th>
                        </thead>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

@includeIf('produk.form')
@endsection

@push('scripts')
<script>
    let table;

    $(function () {
        table = $('.table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            ajax: {
                url: '{{ route('produk.data') }}',
            },
            columns: [
                {data: 'select_all', searchable: false, sortable: false},
                {data: 'DT_RowIndex', searchable: false, sortable: false},
                {data: 'kode_produk'},
                {data: 'nama_produk'},
                {data: 'nama_kategori'},
                // {data: 'merk'},
                {data: 'harga_beli'},
                {data: 'harga_jual'},
                {data: 'diskon'},
                {data: 'stok'},
                {data: 'taxe'},
                {data: 'aksi', searchable: false, sortable: false},
            ]
        });

        $('#modal-form').validator().on('submit', function (e) {
            if (! e.preventDefault()) {
                $.post($('#modal-form form').attr('action'), $('#modal-form form').serialize())
                    .done((response) => {
                        $('#modal-form').modal('hide');
                        table.ajax.reload();
                    })
                    .fail((errors) => {
                        alert('Impossible d\'enregistrer les données');
                        return;
                    });
            }
        });

        /*$('[name=select_all]').on('click', function () {
            $(':checkbox').prop('checked', this.checked);
        });*/
        // master checkbox: toggle only product checkboxes inside the form
        $('[name=select_all]').on('click', function () {
            $('.form-produk input[name="id_produk[]"]').prop('checked', this.checked);
        });

        // keep master checkbox state in sync when user toggles individual boxes
        $(document).on('change', '.form-produk input[name="id_produk[]"]', function () {
            const total = $('.form-produk input[name="id_produk[]"]').length;
            const checked = $('.form-produk input[name="id_produk[]"]:checked').length;
            $('[name=select_all]').prop('checked', total > 0 && total === checked);
        });
    });

    function addForm(url) {
        $('#modal-form').modal('show');
        $('#modal-form .modal-title').text('Ajouter un Produit');

        $('#modal-form form')[0].reset();
        $('#modal-form form').attr('action', url);
        $('#modal-form [name=_method]').val('post');
        $('#modal-form [name=nama_produk]').focus();
    }

    function editForm(url) {
        $('#modal-form').modal('show');
        $('#modal-form .modal-title').text('Modifier le Produit');

        $('#modal-form form')[0].reset();
        $('#modal-form form').attr('action', url);
        $('#modal-form [name=_method]').val('put');
        $('#modal-form [name=nama_produk]').focus();

        $.get(url)
            .done((response) => {
                $('#modal-form [name=nama_produk]').val(response.nama_produk);
                $('#modal-form [name=id_kategori]').val(response.id_kategori);
                $('#modal-form [name=merk]').val(response.merk);
                $('#modal-form [name=harga_beli]').val(response.harga_beli);
                $('#modal-form [name=harga_jual]').val(response.harga_jual);
                $('#modal-form [name=diskon]').val(response.diskon);
                $('#modal-form [name=stok]').val(response.stok);
                $('#modal-form [name=taxe]').val(response.taxe);
            })
            .fail((errors) => {
                alert('Impossible d\'afficher les données');
                return;
            });
    }

    function deleteData(url) {
        if (confirm('Êtes-vous sûr de vouloir supprimer les données sélectionnées ?')) {
            $.post(url, {
                    '_token': $('[name=csrf-token]').attr('content'),
                    '_method': 'delete'
                })
                .done((response) => {
                    table.ajax.reload();
                })
                .fail((errors) => {
                    alert('Impossible de supprimer les données');
                    return;
                });
        }
    }

    function deleteSelected(url) {
        const count = $('.form-produk input[name="id_produk[]"]:checked').length;
        if (count > 0) {
            if (confirm('Êtes-vous sûr de vouloir supprimer les données sélectionnées ?')) {
                $.post(url, $('.form-produk').serialize())
                    .done((response) => {
                        table.ajax.reload();
                    })
                    .fail((errors) => {
                        alert('Impossible de supprimer les données');
                        return;
                    });
            }
        } else {
            alert('Sélectionnez les données à supprimer');
            return;
        }
    }

    function cetakBarcode(url) {
        const count = $('.form-produk input[name="id_produk[]"]:checked').length;
        if (count < 1) {
            alert('Sélectionnez les produits à imprimer');
            return;
        } /*else if ($('input:checked').length < 3) {
            alert('Sélectionnez au moins 3 données à imprimer');
            return;
        } */else {
            $('.form-produk')
                .attr('target', '_blank')
                .attr('action', url)
                .submit();
        }
    }
</script>
@endpush
