<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
    }
    public function datatables()
    {
        $cinemas = Cinema::query();
        // DataTable::of($cinemas) -> mengambil data dari query model cinema, keseluruhan field
        // addColumn -> menambahkan column yg bukan bagian dari field cinemas, biasanya digunakan untuk button atau field yg nilainya akan diolah/manipulasi
        // addIndexColumn -> mengambil index data, mulai dari 1
        return DataTables::of ($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function($cinema){
            $btnDetail = '<button class="btn btn-secondary me-2"onclick="showModal( '.$cinema.' )">Detail</button>';
            $btnEdit = ' <a href="'. route('admin.cinemas.edit', $cinema->id).'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = ' <form action="'.route('admin.cinemas.delete',$cinema->id).'" method="POST">'. @csrf_field() . method_field('DELETE').'<button type="submit" class="btn btn-danger">Hapus</button></form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
        // rawColumns -> mendaftarkan column yang baru dibuat pada addColumn
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request ->validate([
            'name'=> 'required',
            'location'=> 'required|min:10',
        ], [
            'name.required' => 'Nama bioskop harus diisi',
            'location.required' => 'Lokasi harus diisi',
            'location.min' => 'Lokasi harus diisi minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name'=>$request->name,
            'location'=>$request->location,

        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data baru!');

        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id) 
    // ($id) : parameter
    {
        //edit($id) => $id dari {id} di route edit
        // Cinema::find :mencari data di table cinemas berdasarkan id
        $cinema = Cinema::find($id);
        // dd: cek data
        // dd($cinema-> toArray());
        return view('admin.cinema.edit', compact('cinema'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //(Request $request, $id) : request $request (ngambil data form), $id ngamvil parameter placeholder {id} dari route
        $request -> validate([
            'name'=> 'required',
            'location'=> 'required|min:10'
        ], [
            'name.required'=> 'Nama bioskop harus diisi',
            'location.required'=> 'Lokasi bioskop harus diisi',
            'location.min'=> 'Lokasi bioskop harus siisi minimal 10 karakter',

        ]);
        $updateData = Cinema::where ('id', $id)->update([
            'name'=>$request->name,
            'location'=>$request->location,
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // count() : menghitung jumlah data yang didapat
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
       
    }
     Cinema::where('id', $id )-> delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data!');
        
}
    public function export()
    {
        //nama file yang akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-cinema.xlsx";
        return Excel::download(new CinemaExport, $fileName);

        
    }
     public function trash()
    {
        // onlyTrashed : filter data yang sudah dihapus delete_at bukan NULL
        $cinemaTrash = cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id)
    {
        $cinema = cinema::onlyTrashed()->find($id);
        // restore() :  mengembalikan data yang sudah dihapus (menghapus tanggal paa delete_at)
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        
        $cinema = cinema::onlyTrashed()->find($id); 
        // forceDelete() : menghapus data secara permanent, data hilang bahkan dari database nya
        $cinema->forceDelete();
        return redirect()->back()->with('succes', 'berhasil menghapus data seutuhnya');
    }
    
    public function cinemaList() {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id){
        // whereHas ('namarelasi', function($q) {..} : argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi ) optional)
        // whereHas ('namarelasi')->Movie::whereHas('schedules') mengambil data film hanya yang memiliki relasi (memiliki data) schedules
        // whereHas ('namarelasi' function ($q) {..})-> Schedule::whereHas('movie', function ($q) {$q->where('actived', 1)}) mengambil data schedule hanya yang memiliki relasi(memiliki data ) movie dn nilai actived pada movienya 1
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact ('schedules'));
    }

}
