<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $uploads = '/career/';

    public function getFileAttribute($photo)
    {
        return $this->uploads . $photo;
    }
}
