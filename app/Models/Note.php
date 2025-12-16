<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $primaryKey = 'note_id';
    protected $fillable = ['title', 'subtitle', 'content', 'date', 'img', 'img_description'];
}
