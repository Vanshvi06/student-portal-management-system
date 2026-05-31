<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slink extends Model
{
    use HasFactory;

    protected $fillable = ['sname', 'link', 'fr_user_id'];
}
