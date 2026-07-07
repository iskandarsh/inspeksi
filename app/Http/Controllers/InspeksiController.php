<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanInspeksi;
use App\Models\Inspeksi;
use App\Models\User;
use App\Models\Daerah;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class InspeksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function UploadImage(Request $request)
    {
        $id = $request->input('id');
        $uid = $request->input('uid');
        $did = $request->input('did');
        $kid = $request->input('kid');
        $tgl = $request->input('tgl');
        $desc = $request->input('desc');

        $foto = $request->file('camera-image');
        $namafoto = Str::uuid() . '.' . $foto->extension();
        $foto->move(public_path('images/inspeksi'), $namafoto);

        $update =  DB::table('laporan_inspeksi')
            ->join('inspeksi', 'laporan_inspeksi.inspeksi_id', '=', 'inspeksi.id')
            ->where('user_id', $uid)
            ->where('inspeksi.id', $kid)
            ->where('tanggal', $tgl)
            ->updateOrInsert(
                ['laporan_inspeksi.inspeksi_id' => $kid, 'daerah_id' => $did],
                ['foto' => $namafoto, 'deskripsi' => $desc]
            );

        return response()->json([
            'message' => 'Images Uploaded Success : ' . $desc,
        ], 200);
    }
    function DeleteUploadImage(Request $request)
    {
        $uid = $request->input('uid');
        $did = $request->input('did');
        $kid = $request->input('kid');
        $tgl = $request->input('tgl');
        $filepath = $request->input('path');

        $filename = public_path('images/inspeksi/' . $filepath);
        if (File::exists($filename)) {
            File::delete($filename);
            $delete = DB::table('laporan_inspeksi')
                ->join('inspeksi', 'laporan_inspeksi.inspeksi_id', '=', 'inspeksi.id')
                ->where('inspeksi.user_id', $uid)
                ->where('inspeksi.id', $kid)
                ->where('inspeksi.tanggal', $tgl)
                ->where('laporan_inspeksi.foto', $filepath)
                ->where('laporan_inspeksi.daerah_id', $did)
                ->delete();
            // ->updateOrInsert(
            //     ['laporan_inspeksi.inspeksi_id' => $kid, 'daerah_id'=> $did],
            //     ['foto' => '']
            // );
            return $delete;
        }
        return response()->json([
            'message' => 'Images file path are not found',
        ], 404);
    }

    public function inspeksi()
    {
        // $users = [2]; // Replace with the desired user_id values
        if (Auth::check() && Auth::id() !== 1) {
            # code...
            $users = [Auth::id()];
            // $users = [auth()->user()->id];
            $result = DB::table('inspeksi as i')
                ->leftJoin('kategori as k', 'i.kategori_id', '=', 'k.id')
                ->leftJoin('daerah as d', 'd.kategori_id', '=', 'k.id')
                ->leftJoin('laporan_inspeksi as l', function ($join) {
                    $join->on('l.inspeksi_id', '=', 'i.id')
                        ->on('l.daerah_id', '=', 'd.id');
                })
                ->where('i.user_id', Auth::id())
                ->select(
                    'i.tanggal as inspeksi_tanggal',
                    'k.nama_kategori',
                    'k.id as kategori_id',
                    'd.nama_daerah',
                    'd.id as daerah_id',
                    'l.foto',
                    'l.deskripsi as deskripsi',
                    'i.id as inspeksi_id'
                )
                ->orderBy('k.nama_kategori')
                ->get();
            $daerah = $result;

            $laporan_inspeksi = LaporanInspeksi::with('inspeksi')->get();

            $inspeksi = Inspeksi::with('laporan_inspeksi')
                ->with('kategori')
                ->where('inspeksi.user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();

            dd($result);
            return view('app.form-inspeksi', ['daerah' => $daerah, 'laporan_inspeksi' => $laporan_inspeksi, 'inspeksi' => $inspeksi]);
        } else {
            return  redirect()->route('app-index');
        }
    }

    public function index()
    {
        echo 'hai';
        //
        $inspectionStatus = DB::table('inspeksi AS i')
            ->leftJoin('kategori AS k', 'i.kategori_id', '=', 'k.id')
            ->leftJoin('daerah AS d', 'd.kategori_id', '=', 'k.id')
            ->leftJoin('laporan_inspeksi AS l', function ($join) {
                $join->on('l.inspeksi_id', '=', 'i.id')
                    ->on('l.daerah_id', '=', 'd.id');
            })
            // ->where('i.user_id', 2)
            ->selectRaw('i.id AS inspeksi_id, 
        CASE 
            WHEN COUNT(DISTINCT d.id) = COUNT(l.foto) 
            THEN \'complete\'
            ELSE \'uncomplete\'
        END AS status')
            ->groupBy('i.id')
            ->orderBy('i.tanggal', 'desc')
            ->get();

        if (Auth::id() !== 1) {
            # code...
            $event = DB::table('inspeksi')
                ->join('kategori', 'inspeksi.kategori_id', '=', 'kategori.id')
                ->join('users', 'users.id', '=', 'inspeksi.user_id')
                ->select(
                    'users.name',
                    'kategori.nama_kategori',
                    'inspeksi.tanggal',
                    'inspeksi.user_id',
                    'inspeksi.id'
                )
                ->where('inspeksi.user_id', Auth::id())
                ->get();
            $data = [];
            foreach ($event as $key) {
                # code...
                $data[] = (object)[
                    'title' => $key->name . ' - ' . $key->nama_kategori,
                    'start' => $key->tanggal,
                    'url' => "inspeksi/detail" . '/' . $key->user_id . "/" . $key->id,
                ];
            }
            return view('auth.inspeksi.index', [
                'event' => $data,
                'inspeksi' => Inspeksi::with('user')
                    ->with('kategori')
                    ->with('laporan_inspeksi')
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get()
            ]);
        }
        $event = DB::table('inspeksi')
            ->join('kategori', 'inspeksi.kategori_id', '=', 'kategori.id')
            ->join('users', 'users.id', '=', 'inspeksi.user_id')
            ->select(
                'users.name',
                'kategori.nama_kategori',
                'inspeksi.tanggal',
                'inspeksi.user_id',
                'inspeksi.id'
            )
            ->get();

        $data = [];
        foreach ($event as $key) {
            # code...
            $data[] = (object)[
                'title' => $key->name . ' - ' . $key->nama_kategori,
                'start' => $key->tanggal,
                'url' => "inspeksi/detail" . '/' . $key->user_id . "/" . $key->id,
            ];
        }
        return view('auth.inspeksi.index', [
            'event' => $data,
            'inspeksi' => Inspeksi::with('user')
                ->with('kategori')
                ->with('laporan_inspeksi')
                ->orderBy('inspeksi.tanggal', 'desc')
                ->get(),
            'status' => $inspectionStatus
        ]);
    }
    public static function detail($id_user, $id_inspeksi)
    {
        $users = [$id_user];
        $result = DB::table('inspeksi as i')
            ->leftJoin('kategori as k', 'i.kategori_id', '=', 'k.id')
            ->leftJoin('users as u', 'i.user_id', '=', 'u.id')
            ->leftJoin('daerah as d', 'd.kategori_id', '=', 'k.id')
            ->leftJoin('laporan_inspeksi as l', function ($join) {
                $join->on('l.inspeksi_id', '=', 'i.id')
                    ->on('l.daerah_id', '=', 'd.id');
            })
            ->where('i.user_id', $id_user)
            ->where('i.id', $id_inspeksi) // Add this line to filter by inspeksi_id
            ->select(
                'i.tanggal as inspeksi_tanggal',
                'k.nama_kategori',
                'k.id as kategori_id',
                'd.nama_daerah',
                'd.id as daerah_id',
                'l.foto',
                'l.deskripsi as deskripsi',
                'u.name as nama',
                'i.id as inspeksi_id'
            )
            ->orderBy('k.nama_kategori')
            ->get();
        return view('auth.inspeksi.detail', [
            'inspeksi' => $result,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('auth.inspeksi.create', [
            'kategori' => Kategori::all(),
            'user' => User::where('level', "=", 'user')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'user_id' => 'required|max:5',
            'kategori_id' => 'required',
            'tgl_inspeksi' => 'required',
        ]);
        $cek = Inspeksi::where('user_id', $validatedData['user_id'])
            ->where('kategori_id', $validatedData['kategori_id'])
            ->where('tanggal', $validatedData['tgl_inspeksi'])
            ->get();
        if ($cek->count() > 0) {
            # code...
            return redirect()->to('/inspeksi/create')->with('error', 'Gagal : Data sudah tersedia!');
        }
        Inspeksi::create(
            [
                'user_id' => $validatedData['user_id'],
                'kategori_id' => $validatedData['kategori_id'],
                'tanggal' => Carbon::parse($validatedData['tgl_inspeksi'])->format('Y-m-d'),
            ]
        );
        return redirect()->to('/inspeksi')->with('message', 'Data inspeksi untuk user berhasil tersimpan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $foto = Inspeksi::find($id)->laporan_inspeksi()->get();

        foreach ($foto as $key) {
            # code...
            $filename = public_path('images/inspeksi/' . $key->foto);
            if (File::exists($filename)) {
                File::delete($filename);
            }
        }
        Inspeksi::destroy($id);
        return back()->with('delete', 'Data pengaduan berhasil dihapus');
    }
}
