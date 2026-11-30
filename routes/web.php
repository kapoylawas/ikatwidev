<?php

use App\Exports\UsersExport;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// //route info index
Route::get('/info', [\App\Http\Controllers\Auth\InfoController::class, 'index'])->name('info')->middleware('guest');

// //route register index
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'index'])->name('register')->middleware('guest');

Route::get('/register/cities', [\App\Http\Controllers\Auth\RegisterController::class, 'getCities'])->name('register');

//route register store
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'store'])->name('register.store')->middleware('guest');

//route login index
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'index'])->name('login')->middleware('guest');

// route lupa password
Route::get('/reset-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'index'])->name('reset-password')->middleware('guest');
Route::get('/resetPassword', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'index'])->middleware('guest');
Route::post('/resetPassword', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'store'])->name('resetPassword')->middleware('guest','throttle:20,1');
Route::post('/reset-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'store'])->middleware('guest','throttle:20,1');

//route login store anggota lama
Route::post('/loginAnggotaLama', [\App\Http\Controllers\Auth\LoginController::class, 'store'])->name('login.store')->middleware('guest', 'throttle:40,1');

//route login store anggota baru
Route::post('/loginAnggotaBaru', [\App\Http\Controllers\Auth\LoginController::class, 'storeAnggotaBaru'])->name('login.storeAnggotaBaru')->middleware('guest', 'throttle:40,1');

//route logout
Route::post('/logout', \App\Http\Controllers\Auth\LogoutController::class)->name('logout')->middleware('auth');

Route::get('/sig/verify', [\App\Http\Controllers\Account\SigController::class, 'verifyQRCode'])
    ->name('sig.verify')->middleware('guest');

//prefix "account"
Route::prefix('account')->group(function () {
    //middleware "auth"
    Route::group(['middleware' => ['auth']], function () {
        //route dashboard
        Route::get('/dashboard', App\Http\Controllers\Account\DashboardController::class)->name('account.dashboard');

        //route resource biodata   
        Route::resource('/biodatas', \App\Http\Controllers\Account\BiodataController::class, ['as' => 'account'])->middleware('permission:biodatas.index');

        //route resource tagihan iuran   
        Route::post('/tagihan/create-due-cart', [\App\Http\Controllers\Account\TagihanController::class, 'createDueCart'])->name('account.tagihan.create_due_cart');
        Route::resource('/tagihan', \App\Http\Controllers\Account\TagihanController::class, ['as' => 'account'])->middleware('permission:tagihan.index');

        //route resource tagihan upload dokumen   
        Route::resource('/documents', \App\Http\Controllers\Account\DocumentController::class, ['as' => 'account'])->middleware('permission:documents.index');

        //route resource ejurnal
        Route::resource('/ejurnal', \App\Http\Controllers\Account\EjurnalController::class, ['as' => 'account'])->middleware('permission:documents.index');

        //route resource pengajuan
        Route::resource('/pengajuan', \App\Http\Controllers\Account\PengajuanController::class, ['as' => 'account'])->middleware('permission:pengajuan.index');

        // route resource sig
        Route::resource('/sig', \App\Http\Controllers\Account\SigController::class, ['as' => 'account'])->middleware('permission:ekta.index');

        //route resource dpw
        Route::resource('/dpw', \App\Http\Controllers\Account\DpwController::class, ['as' => 'account'])->middleware('permission:dpw.index');

        //route resource videos
        Route::resource('/videos', \App\Http\Controllers\Account\VideoController::class, ['as' => 'account'])->middleware('permission:videos.index');

        //route resource materi videos
        Route::resource('/materi', \App\Http\Controllers\Account\MateriController::class, ['as' => 'account'])->middleware('permission:videousers.index');

        //route resource materi videos
        Route::resource('/donasi', \App\Http\Controllers\Account\DonasiController::class, ['as' => 'account'])->middleware('permission:videousers.index');

        //route resource print
        Route::resource('/print', \App\Http\Controllers\Account\PengajuanPrintController::class, ['as' => 'account'])->middleware('permission:pengajuan.index');

        //route resource print
        Route::resource('/arsips', \App\Http\Controllers\Account\ArsipPrintController::class, ['as' => 'account'])->middleware('permission:verifPengajuan.index');

        //route resource dpc
        Route::resource('/dpc', \App\Http\Controllers\Account\DpcController::class, ['as' => 'account'])->middleware('permission:dpc.index');

        //route resource pengajuan
        Route::resource('/verifPengajuan', \App\Http\Controllers\Account\verifPengajuanController::class, ['as' => 'account'])->middleware('permission:verifPengajuan.index');

        //route resource pengajuan dpw
        Route::resource('/verifPengajuanDpw', \App\Http\Controllers\Account\AdminDpwController::class, ['as' => 'account'])->middleware('permission:verifPengajuanDpw.index');

        //route resource pengajuan dpc
        Route::resource('/verifPengajuanDpc', \App\Http\Controllers\Account\AdminDpcController::class, ['as' => 'account'])->middleware('permission:verifPengajuanDpc.index');

        // verifikasi anggota baru list
        Route::get('/verifikasi-users', [\App\Http\Controllers\Account\UserController::class, 'verifikasiList'])->name('account.users.verifikasi')->middleware('permission:users.index');

        Route::post('/verifikasi-users/massal', [\App\Http\Controllers\Account\UserController::class, 'verifikasiMassal'])->name('account.users.verifikasi_massal')->middleware('permission:users.index');

        // cek status anggota STR
        Route::get('/users/verifikasiAnggota/{id}', [\App\Http\Controllers\Account\UserController::class, 'verifikasiAnggota']);

        // cek status anggota STR
        Route::get('/documents/showstr/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'showStr'])->name('account.documents.showstr');

        // create anggota STR
        Route::get('/documents/createstr/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'createStr'])->name('account.documents.createstr');

        // delete anggota str
        Route::delete('/documents/hapus_str/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'hapus'])->name('account.documents.hapus_str');

        //route store image product
        Route::post('/documents/storestr', [\App\Http\Controllers\Account\DocumentController::class, 'storeStr'])->name('account.documents.storestr');

        // show sip
        Route::get('/documents/showsip/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'showSip'])->name('account.documents.showsip');

        //  show create sip
        Route::get('/documents/createsip/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'createSip'])->name('account.documents.createsip');

        //  store sip
        Route::post('/documents/storesip', [\App\Http\Controllers\Account\DocumentController::class, 'storeSip'])->name('account.documents.storesip');

        //  delete sip
        Route::delete('/documents/hapus_sip/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'deletesip'])->name('account.documents.hapus_sip');

        // show ijazah
        Route::get('/documents/showIjazah/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'showIjazah'])->name('account.documents.showIjazah');

        // show create ijazah
        Route::get('/documents/createIjazah/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'createIjazah'])->name('account.documents.createIjazah');

        // store ijazah
        Route::post('/documents/storeijazah', [\App\Http\Controllers\Account\DocumentController::class, 'storeIjazah'])->name('account.documents.storeijazah');

        Route::delete('/documents/hapus_ijazah/{id}', [\App\Http\Controllers\Account\DocumentController::class, 'deleteijazah'])->name('account.documents.hapus_ijazah');

        //route resource EKTA   
        Route::resource('/ekta', \App\Http\Controllers\Account\EktaController::class, ['as' => 'account']);

        //route permissions
        Route::get('/permissions', \App\Http\Controllers\Account\PermissionController::class)->name('account.permissions.index')->middleware('permission:permissions.index');

        //route resource roles
        Route::resource('/roles', \App\Http\Controllers\Account\RoleController::class, ['as' => 'account'])
            ->middleware('permission:roles.index|roles.create|roles.edit|roles.delete');

        //route resource users
        Route::resource('/users', \App\Http\Controllers\Account\UserController::class, ['as' => 'account'])
            ->middleware('permission:users.index|users.create|users.edit|users.delete');


        //route resource wilayah dpw
        Route::resource('/wilayah', \App\Http\Controllers\Account\WilayahCabangAdminController::class, ['as' => 'account'])
            ->middleware('permission:wilayah.index|wilayah.create|wilayah.edit|wilayah.delete');

        //route resource wilayah dpc
        Route::resource('/areadpc', \App\Http\Controllers\Account\WilayahdpcAdminController::class, ['as' => 'account'])->middleware('permission:wilayah.index|wilayah.create|wilayah.edit|wilayah.delete');

        //route resource kegiatan
        Route::resource('/kegiatan', \App\Http\Controllers\Account\AdminKegiatanController::class, ['as' => 'account'])->middleware('permission:kegiatan.index');

        //route resource Pengurus
        Route::resource('/pengurus', \App\Http\Controllers\Account\PengurusController::class, ['as' => 'account'])->middleware('permission:pengurus.index');

        //route resource categories
        Route::resource('/categories', \App\Http\Controllers\Account\CategoryController::class, ['as' => 'account'])
            ->middleware('permission:categories.index|categories.create|categories.edit|categories.delete');

        //route store image product
        Route::post('/products/store_image_product', [\App\Http\Controllers\Account\ProductController::class, 'storeImageProduct'])->name('account.products.store_image_product');

        //route destroy image product
        Route::delete('/products/destroy_image_product/{id}', [\App\Http\Controllers\Account\ProductController::class, 'destroyImage'])->name('account.products.destroy_image_product');

        //route resource products
        Route::resource('/products', \App\Http\Controllers\Account\ProductController::class, ['as' => 'account'])
            ->middleware('permission:products.index|products.create|products.show|products.edit|products.delete');

        //route transactions index
        Route::get('/transactions', [App\Http\Controllers\Account\TransactionController::class, 'index'])->name('account.transactions.index')
            ->middleware('permission:transactions.index');
        
        //route transactions show
        Route::get('/transactions/{invoice}', [App\Http\Controllers\Account\TransactionController::class, 'show'])->name('account.transactions.show')
            ->middleware('permission:transactions.show');
        
        //route transactions cancel
        Route::post('/transactions/{invoice}/cancel', [App\Http\Controllers\Account\TransactionController::class, 'cancel'])->name('account.transactions.cancel');
        
        //route transactions retry
        Route::post('/transactions/{invoice}/retry', [App\Http\Controllers\Account\TransactionController::class, 'retry'])->name('account.transactions.retry');

        //route transactions delete
        Route::delete('/transactions/{invoice}', [App\Http\Controllers\Account\TransactionController::class, 'destroy'])->name('account.transactions.destroy')
            ->middleware('permission:transactions.index');

        //route transaksi donasi index
        Route::get('/transaksi-donasi', [App\Http\Controllers\Account\TransaksiDonasiController::class, 'index'])->name('account.transaksi-donasi.index')
            ->middleware('permission:transactions.index');

        //route resource sliders
        Route::resource('/sliders', App\Http\Controllers\Account\SliderController::class, ['except' => ['create', 'show', 'edit', 'update'], 'as' => 'account'])
            ->middleware('permission:sliders.index|sliders.create|sliders.delete');

        //route monitoring iuran anggota
        Route::get('/monitoring-iuran', [\App\Http\Controllers\Account\MonitoringIuranController::class, 'index'])->name('account.monitoring-iuran.index')
            ->middleware('permission:transactions.index|tagihan.index|users.index');
        Route::get('/monitoring-iuran/export', [\App\Http\Controllers\Account\MonitoringIuranController::class, 'export'])->name('account.monitoring-iuran.export')
            ->middleware('permission:transactions.index|tagihan.index|users.index');

        Route::get('/reports/transaction', [\App\Http\Controllers\Account\TransactionController::class, 'export'])->name('account.reports.transaction');

        Route::get('/cetak/ekta', [\App\Http\Controllers\Account\EktaController::class, 'cetakekta'])->name('account.cetak.ekta');

        Route::match(['put', 'post'], '/users/verifNoAnggota/{user}', [\App\Http\Controllers\Account\UserController::class, 'updateVerifikasiAnggota'])->name('account.users.verif_no_anggota');

        Route::post('/users/{id}/deactivate', [\App\Http\Controllers\Account\UserController::class, 'deactivate'])->name('account.users.deactivate')->middleware('permission:users.edit');
        Route::post('/users/{id}/reactivate', [\App\Http\Controllers\Account\UserController::class, 'reactivate'])->name('account.users.reactivate')->middleware('permission:users.edit');

        Route::get('export-users', function () {
            return Excel::download(new UsersExport, 'usrs.xlsx');
        });
    });
});

/**
 * route home
 */
Route::get('/', \App\Http\Controllers\Web\HomeController::class)->name('web.home.index');

/**
 * route category anggota
 */
Route::get('/anggota', [\App\Http\Controllers\Web\AnggotaController::class, 'index'])->name('web.anggota.index');

/**
 * route category wilayah dan anggota dpw
 */
Route::get('/wilayah', [\App\Http\Controllers\Web\WilayahCabangController::class, 'index'])->name('web.wilayah.index');

/**
 * route category wilayah dan anggota dpc
 */
Route::get('/wilayahdpc', [\App\Http\Controllers\Web\WilayahdpcController::class, 'index'])->name('web.wilayahdpc.index');

/**
 * route category berita
 */
Route::get('/berita', [\App\Http\Controllers\Web\BeritaController::class, 'index'])->name('web.berita.index');

/**
 * route category artikel
 */
Route::get('/artikel', [\App\Http\Controllers\Web\ArtikelController::class, 'index'])->name('web.artikel.index');

/**
 * route category kegiatan
 */
Route::get('/kegiatan', [\App\Http\Controllers\Web\KegiatanController::class, 'index'])->name('web.kegiatan.index');

/**
 * route category history
 */
Route::get('/history', [\App\Http\Controllers\Web\HistoryController::class, 'index'])->name('web.history.index');

/**
 * route category visimisi
 */
Route::get('/visimisi', [\App\Http\Controllers\Web\VisiMisiController::class, 'index'])->name('web.visimisi.index');

/**
 * route category index
 */
Route::get('/categories', [\App\Http\Controllers\Web\CategoryController::class, 'index'])->name('web.categories.index');

/**
 * route category show
 */
Route::get('/categories/{slug}', [\App\Http\Controllers\Web\CategoryController::class, 'show'])->name('web.categories.show');

/**
 * route products index
 */
Route::get('/products', [\App\Http\Controllers\Web\ProductController::class, 'index'])->name('web.products.index');

/**
 * route products show
 */
Route::get('/products/{slug}', [\App\Http\Controllers\Web\ProductController::class, 'show'])->name('web.products.show');

/**
 * route cart index
 */
Route::get('/carts', [\App\Http\Controllers\Web\CartController::class, 'index'])->name('web.carts.index')
    ->middleware('auth');

/**
 * route cart store
 */
Route::post('/carts', [\App\Http\Controllers\Web\CartController::class, 'store'])->name('web.carts.store')
    ->middleware('auth');

/**
 * route cart delete
 */
Route::delete('/carts/{id}', [\App\Http\Controllers\Web\CartController::class, 'destroy'])->name('web.carts.destroy')
    ->middleware('auth');

/**
 * route checkouts index
 */
Route::get('/checkouts', [\App\Http\Controllers\Web\CheckoutController::class, 'index'])->name('web.checkouts.index')
    ->middleware('auth');

/**
 * route checkouts get cities by province ID
 */
Route::get('/checkouts/cities', [\App\Http\Controllers\Web\CheckoutController::class, 'getCities'])->name('web.checkouts.getCities')
    ->middleware('auth');

/**
 * route checkOngkir
 */
Route::post('/checkouts/checkOngkir', [\App\Http\Controllers\Web\CheckoutController::class, 'checkOngkir'])->name('web.checkouts.checkOngkir')
    ->middleware('auth');

/**
 * route checkout store
 */
Route::post('/checkouts', [\App\Http\Controllers\Web\CheckoutController::class, 'store'])->name('web.checkouts.store')
    ->middleware('auth');

/**
 * route callback
 */
Route::post('/callback', \App\Http\Controllers\Web\CallbackController::class)->name('web.callback');

/**
 * route search
 */
Route::post('/search', \App\Http\Controllers\Web\SearchController::class)->name('web.search.index');

/**
 * route search anggota
 */
Route::post('/searchAnggota', \App\Http\Controllers\Web\SearchAnggotaController::class)->name('web.searchAnggota.index');

// cek status anggota STR
Route::get('/cekstatus', [\App\Http\Controllers\Account\UserController::class, 'ceAktiv']);
Route::get('/cekstatusStr', [\App\Http\Controllers\Account\UserController::class, 'ceAktistr']);
