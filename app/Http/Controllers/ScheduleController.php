<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Cinema;
use App\Models\Movie;
use App\Exports\ScheduleExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = Cinema::all();
        $movies = Movie::all();

        // with() : memanggil detail relasi, tidak hanya angka id nya
        // isi with() dari function reasi di model
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // karna hours array, yg divalidasi isi itemnya meggunakan (.*)
            // date_format: bentuk item arraynya berupa format waktu H:i
            'hours.*' => 'required|date_format:H:i',
        ],[
            'cinema_id.required' => 'Bioskop harus dipilih.',
            'movie_id.required' => 'Film harus diisi.',
            'price.required' => 'Harga harus diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'hours.*.required' => 'Jam tayang diisi minimal 1 data.',
            'hours.*.date_format' => 'Jam tayang diisi dengan jam:menit.',
        ]);
        
        // cek apakah data bioskop dan film yang dipilih sudah ada
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        $hoursBefore = $hours ?? [];
        $mergeHours = array_merge($hoursBefore, $request->hours);
        $newHours = array_unique($mergeHours);
        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            'hours' => $newHours,
        ]);
        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)   
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan format jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours
        ]);

        if($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash()
    {
        // onlyTrashed : filter data yang sudah dihapus delete_at bukan NULL
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        // restore() :  mengembalikan data yang sudah dihapus (menghapus tanggal paa delete_at)
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        
        $schedule = Schedule::onlyTrashed()->find($id); 
        // forceDelete() : menghapus data secara permanent, data hilang bahkan dari database nya
        $schedule->forceDelete();
        return redirect()->back()->with('succes', 'berhasil menghapus data seutuhnya');
    }
    public function export()
{
      $fileName = 'data-schedule.xlsx';
    return Excel::download(new ScheduleExport, $fileName);
}

    public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie']);
        return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('cinema_name', function($schedule){
            return $schedule->cinema->name;
        })
        ->addColumn('movie_title', function($schedule){
            return $schedule->movie->title;
        })
        ->addColumn('price', function($schedule){
            return $schedule->price;
        })
        ->addColumn('hours_formatted', function($schedule){
            return implode(', ', $schedule->hours);
        })
        ->addColumn('action', function($schedule){
            $btnDetail = '<button class="btn btn-secondary me-2" onclick="showModal('.$schedule.')">Detail</button>';
            $btnEdit = '<a href="'.route('staff.schedules.edit', $schedule->id).'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="'.route('staff.schedules.delete', $schedule->id).'" method="POST">'.@csrf_field().method_field('DELETE').'<button type="submit" class="btn btn-danger">Hapus</button></form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . '</div>';
        })
        ->filterColumn('cinema_name', function($query, $keyword) {
            $query->whereHas('cinema', function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%");
            });
        })
        ->filterColumn('movie_title', function($query, $keyword) {
            $query->whereHas('movie', function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%");
            });
        })
        ->rawColumns(['action'])
        ->make(true);
    }web
    public function showSeats($scheduleId, $hourId)
    {
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        $hour = $schedule['hours'][$hourId];
        return view('schedule.show-seats', compact('schedule', 'hour'));
    }
}

// public function datatables()
// {
//     $schedules = Schedule::with(['cinema', 'movie']);
//     return DataTables::of($schedules)
//     ->addIndexColumn()
//     ->addColumn('cinema_name', function($schedule){
//         return $schedule->cinema->name;
//     })
//     ->addColumn('movie_title', function($schedule){
//         return $schedule->movie->title;
//     })
//     ->addColumn('price_formatted', function($schedule){
                
            
