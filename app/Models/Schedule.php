<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    protected function casts() : array
    {
        return[
            //agar format data yang disimpan array bukan json
            'hours' => 'array'
        ];
    }

    public function cinema()
    {
        //karena menyimpan foreign key di definisikan dengan : belongsTo
        //kalau nama fk ga sesuai standar return $this->belongsTo(Cinema::class, 'nama fk', 'nama pk');
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        //karena menyimpan foreign key di definisikan dengan : belongsTo
        return $this->belongsTo(Movie::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
