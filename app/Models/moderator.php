<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class moderator extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'contact', 'address', 'image', 'fr_user_id'];
}
