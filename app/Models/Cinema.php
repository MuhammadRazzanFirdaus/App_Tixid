<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //mengaktifkan softdelete : menghapus tanpa hilang permanent di db
    use SoftDeletes;

    //mendaftarkan column-column selain yang bawaannya, selain id dan timestapms softdeletes. agar dapat diisi datanya ke column tersebut
    protected $fillable = ['name', 'location'];

    //mendefinisikan relasi, one to many (cinema ke schedule)
    //many di schedule, jadi nama fungsinya jamak (s)
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
