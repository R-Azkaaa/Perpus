<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
 protected $fillable = [
    'title',
    'author',
    'kategori_id',
    'stock',
    'file_path'
];
public function kategori()
{
    return $this->belongsTo(Kategori::class, 'kategori_id');
}


}
