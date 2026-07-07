<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\DaerahController;
use App\Http\Controllers\InspeksiController;
use Illuminate\Support\Facades\DB;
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
Route::get('menu-footer', function () { return view('app.partials.menu-footer'); })->name('menu-footer');
Route::get('menu-colors', function () { return view('app.partials.menu-colors'); })->name('menu-colors');
Route::get('menu-main', function () { return view('app.partials.menu-main'); })->name('menu-main');
Route::get('menu-share', function () { return view('app.partials.menu-share'); })->name('menu-share');
Route::get('apps/home', function () { 
  $teknisi = User::where('level','teknisi')->get();
  return view('app.index',['teknisi' => $teknisi]); 
})->name('app-index')->middleware('auth');
Route::get('apps', function () { 
  if (Auth::check()) {
    # code...
    return redirect()->route('app-index');
  }
  return redirect()->route('app-login');
})->name('home');

Route::get('/optimize', function () { return  \Artisan::call('optimize:clear'); });
Route::get('/unlink', function () { return  \Artisan::call('storage:unlink'); });

Route::get('apps/inspeksi', [InspeksiController::class, 'inspeksi'])->name('app-forms');
Route::get('apps/profile', function () { return view('app.profile'); })->name('app-profile');
Route::get('/apps/login', function () { return view('app.login'); })->name('app-login');


Route::middleware('guest')->group(function () {
  Route::get('/', function () {
    return view('guest.index');
  });
  Route::get('/auth/login', [AuthController::class, 'login_page'])->name('login');
  Route::post('/auth/login', [AuthController::class, 'login']);
  Route::post('/apps/auth/login', [AuthController::class, 'app_login']);
  Route::get('/auth/register', [AuthController::class, 'register_page']);
  Route::post('/auth/register', [AuthController::class, 'register']);
});

Route::post('upload-image', [InspeksiController::class, 'UploadImage']);
Route::post('delete-image', [InspeksiController::class, 'DeleteUploadImage']);

// Route::post('upload-image', function (Request $request) {
//   // Storage::put('hasil-camera.jpg',$request->file('camera-image'));
//   $id = $request->input('id');
//   $request->file('camera-image')->move(public_path('images/inspeksi'), 'hasil-camera-'.$id.'.jpg');
//   return response('Image Berhasil Dikirim', 200)
//                 ->header('Content-Type', 'text/plain');
// });

Route::middleware('auth')->group(function () {
  // Route::get('/admin/dashboard', [DashboardController::class, 'index']);
  Route::get('/dashboard', function () {
    if (Auth::user()->level == "admin") {
      # code...
      $pengaduan = Pengaduan::orderBy('created_at', 'desc')->get(); 
    }else{
      $pengaduan = Pengaduan::where('user_id',Auth::id())->orderBy('created_at', 'desc')->get(); 
    }
    return view('auth.dashboard.index', [
      'pengaduan' => $pengaduan,
      'pengaduan_limit' => Pengaduan::where('status', 'Menunggu konfirmasi')->where('user_id',Auth::id())->orderBy('created_at', 'desc')->limit(5)->get(),
      'users' => User::where('level', 'user')->get()->count(),
    ]);
  });


  Route::get('/test', function(){
    $Inspeksi =  DB::table('inspeksi')
        ->where('user_id','2')
        ->where('id','6')
        ->where('tanggal',"2024-05-29")
        ->first();
    return dd($Inspeksi);
  });

  Route::get('/apps/pengaduan-harian', [PengaduanController::class, 'apps_pengaduan'])->name('app-pengaduan-harian');
  // Route::get('/apps/pengaduan-harian', function(){
  //   return view('app.pengaduan-harian');
  // })->name('app-pengaduan-harian');

  Route::get('/pengaduan-saya', [PengaduanController::class, 'index2']);
  Route::resource('/pengaduan', PengaduanController::class);
  Route::put('/pengaduan/{pengaduan:no_pengaduan}/selesai', [PengaduanController::class, 'updateStatus']);
  Route::get('/permohonan-saya', [PermohonanController::class, 'index2']);
  Route::resource('/permohonan', PermohonanController::class);
  Route::resource('/users', UserController::class);

  Route::resource('/kategori', KategoriController::class);
  Route::resource('/daerah', DaerahController::class);
  Route::resource('/inspeksi', InspeksiController::class);
  Route::get('/inspeksi/detail/{id}/{id_inspeksi?}', function (string $id, $id_inspeksi = '') {
    return InspeksiController::detail($id,$id_inspeksi);
  });
  // Route::get('/inspeksi/delete/{id}', function (string $id) {
  //   $foto = App\Models\Inspeksi::find($id)->laporan_inspeksi()->get();
  //   foreach ($foto as $key) {
  //     # code...
  //     echo $key->foto;
  //   }
  // });
  
  Route::post('/auth/logout', [AuthController::class, 'logout']);
  Route::get('/apps/logout', [AuthController::class, 'app_logout'])->name('app-logout');
});
