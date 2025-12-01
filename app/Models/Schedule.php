<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    // casts : memastikan fortmat data

    protected function casts() {
        return [
            // mengubah format json migration hours jd array 
            'hours' => 'array'
        ];
    }
    // schedule pegang posisi kedua panggil relasi dengan belongsTo
    // cinema pegang posisi pertama dan jenis (one) jadi gunakan tunggal


    
    public function cinema(){
        return $this->belongsTo(Cinema::class);
    }


    public function movie(){
        return $this->belongsTo(Movie::class);
    }
}
