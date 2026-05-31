<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'contact', 'address', 'image', 'fr_user_id'];

    public function qualification()
    {
        return $this->hasMany(Qualification::class, 'fr_instructor_id', 'id');
    }
}
