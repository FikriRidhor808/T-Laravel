<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Guru extends Model
// {
//     protected $table = 'guru';

//     protected $fillable = [
//         'nip',
//         'nama',
//         'mata_pelajaran'
//     ];
// }


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';
    protected $fillable = ['nip', 'nama', 'mata_pelajaran'];
}
