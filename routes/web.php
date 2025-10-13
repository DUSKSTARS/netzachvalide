<?php

use App\Http\Controllers\{
    Controller,
    DashboardController,
    KategoriController,
    LaporanController,
    ProdukController,
    MemberController,
    PengeluaranController,
    PembelianController,
    PembelianDetailController,
    PenjualanController,
    PenjualanDetailController,
    SettingController,
    SupplierController,
    UserController,
};
use Illuminate\Support\Facades\Route;


use Illuminate\Http\Request;

Route::get('/', [Controller::class, 'accueil']); // Route pour la page d'accueil qui appelle la méthode 'index' du contrôleur EducMasterPro.// Soumission du formulaire de connexion


Route::get('/NDk0NjM1NTQ3LjE3NDk5NTI5MjM', function(Request $request) {
    // La clé secrète que toi seul connais
    $cleSecrete = 'n£';

    // Vérifie si la clé est dans l'URL
    if ($request->query('key') !== $cleSecrete) {
        abort(404); // Page introuvable si la clé est incorrecte
    }

    return view('auth.login'); // Ta page de connexion
});

// Routes nécessitant une authentification
Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes accessibles uniquement pour Admin (niveau 1)
    Route::group(['middleware' => 'level:1,2,3'], function () {
        Route::get('/kategori/data', [KategoriController::class, 'data'])->name('kategori.data');
        Route::resource('/kategori', KategoriController::class);

        Route::get('/produk/data', [ProdukController::class, 'data'])->name('produk.data');
        Route::post('/produk/delete-selected', [ProdukController::class, 'deleteSelected'])->name('produk.delete_selected');
        Route::post('/produk/cetak-barcode', [ProdukController::class, 'cetakBarcode'])->name('produk.cetak_barcode');
        Route::resource('/produk', ProdukController::class);

        Route::get('/member/data', [MemberController::class, 'data'])->name('member.data');
        Route::post('/member/cetak-member', [MemberController::class, 'cetakMember'])->name('member.cetak_member');
        Route::resource('/member', MemberController::class);

        Route::get('/supplier/data', [SupplierController::class, 'data'])->name('supplier.data');
        Route::resource('/supplier', SupplierController::class);

        Route::get('/pengeluaran/data', [PengeluaranController::class, 'data'])->name('pengeluaran.data');
        Route::resource('/pengeluaran', PengeluaranController::class);

        Route::get('/pembelian/data', [PembelianController::class, 'data'])->name('pembelian.data');
        Route::get('/pembelian/{id}/create', [PembelianController::class, 'create'])->name('pembelian.create');
        Route::resource('/pembelian', PembelianController::class)
            ->except('create');

        Route::get('/pembelian_detail/{id}/data', [PembelianDetailController::class, 'data'])->name('pembelian_detail.data');
        Route::get('/pembelian_detail/loadform/{diskon}/{total}', [PembelianDetailController::class, 'loadForm'])->name('pembelian_detail.load_form');
        Route::resource('/pembelian_detail', PembelianDetailController::class)
            ->except('create', 'show', 'edit');

        Route::get('/penjualan/data', [PenjualanController::class, 'data'])->name('penjualan.data');
        Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
        Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');
        Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
        
      

        // Route::get('/nota-kecil/{id}', [PenjualanController::class, 'showNotaKecil'])->name('transaksi.showNotaKecil');

        
        Route::get('/recuventes', [PenjualanController::class, 'showRecuventes'])->name('recuventes.show');
        Route::get('/factures_non_normalisees', [PenjualanController::class, 'facturesNonNormalisees'])->name('penjualan.factures_non_normalisees');
        Route::get('/factures_normalisees', [PenjualanController::class, 'facturesNormalisees'])
        ->name('penjualan.factures_normalisees');
        // Route::post('/{id}/facture-avoir', [PenjualanController::class, 'factureAvoir'])->name('penjualan.factureAvoir');
        Route::get('/facture-avoir/info', [PenjualanController::class, 'dgiFactureAvoirInfo'])->name('dgi.facture.avoir.info');
        // 🔹 Route pour générer la facture d’avoir localement
        Route::get('/facture-avoir/generer/{id}', [PenjualanController::class, 'genererFactureAvoir'])
            ->name('generer.factureAvoir');

        // 🔹 Route pour confirmer la facture d’avoir auprès de DGI
        Route::post('/facture-avoir/confirmer/{id}', [PenjualanController::class, 'confirmerFactureAvoir'])
            ->name('confirmer.factureAvoir');

        // Route::post('/facture-avoir/confirm/{id}', [PenjualanController::class, 'confirmAvoir'])
        //     ->name('confirm.factureAvoir');
        
        Route::post('/confirm-avoir-facture/{uid}',[PenjualanController::class, 'confirmAvoir'])->name('confirm.factureAvoir');
    
       
        Route::post('/penjualan/detail-normailse', [PenjualanController::class, 'dgiFactureInfo'])->name('penjualan.detail-normailse');


    });

    // Routes accessibles pour Admin (niveau 1) et Magasinier (niveau 3), sauf transactions et système
    Route::group(['middleware' => 'level:1,3'], function () {
        Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
        Route::get('/member', [MemberController::class, 'index'])->name('member.index');
        Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
        Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
        Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    });

    // Routes accessibles pour Admin (niveau 1) et Caissier (niveau 2)
    Route::group(['middleware' => 'level:1,2,3'], function () {
        Route::get('/transaksi/baru', [PenjualanController::class, 'create'])->name('transaksi.baru');
        Route::post('/transaksi/simpan', [PenjualanController::class, 'store'])->name('transaksi.simpan');
        Route::get('/transaksi/selesai', [PenjualanController::class, 'selesai'])->name('transaksi.selesai');
        Route::get('/transaksi/nota-kecil', [PenjualanController::class, 'notaKecil'])->name('transaksi.nota_kecil');
        Route::get('/transaksi/nota-besar', [PenjualanController::class, 'notaBesar'])->name('transaksi.nota_besar');
         Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');

        Route::post('/dgi/facture', [PenjualanController::class, 'dgiFacture'])->name('dgi.facture');
        Route::get('/dgi/facture-info', [PenjualanController::class, 'dgiFactureInfo'])->name('dgi.facture.info');
        
        Route::get('/member/data', [MemberController::class, 'data'])->name('member.data');
        Route::post('/member/cetak-member', [MemberController::class, 'cetakMember'])->name('member.cetak_member');
        Route::resource('/member', MemberController::class);

        Route::get('/transaksi/{id}/data', [PenjualanDetailController::class, 'data'])->name('transaksi.data');
        Route::get('/transaksi/loadform/{diskon}/{total}/{diterima}', [PenjualanDetailController::class, 'loadForm'])->name('transaksi.load_form');
        Route::resource('/transaksi', PenjualanDetailController::class)
            ->except('create', 'show', 'edit');

// nouveau code pour la facture 
            // Affiche la prévisualisation de la facture
Route::post('/dgi/facture/preview', [PenjualanController::class, 'preview'])->name('dgi.facture.preview');
// Route::get('/dgi/facture/preview', [PenjualanController::class, 'preview'])->name('dgi.facture.preview');

// Confirme et finalise l'envoi à la DGI
Route::post('/dgi/facture/confirm', [PenjualanController::class, 'confirm'])->name('dgi.facture.confirm');

    });

    // Rapports, utilisateurs, paramètres : uniquement pour Admin (niveau 1)
    Route::group(['middleware' => 'level:1'], function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/data/{awal}/{akhir}', [LaporanController::class, 'data'])->name('laporan.data');
        Route::get('/laporan/pdf/{awal}/{akhir}', [LaporanController::class, 'exportPDF'])->name('laporan.export_pdf');

        Route::get('/user/data', [UserController::class, 'data'])->name('user.data');
        Route::resource('/user', UserController::class);

        Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
        Route::get('/setting/first', [SettingController::class, 'show'])->name('setting.show');
        Route::post('/setting', [SettingController::class, 'update'])->name('setting.update');
    });

    // Profil pour Admin et Caissier
    Route::group(['middleware' => 'level:1,2,3'], function () {
        Route::get('/profil', [UserController::class, 'profil'])->name('user.profil');
        Route::post('/profil', [UserController::class, 'updateProfil'])->name('user.update_profil');
    });
    
    
});
