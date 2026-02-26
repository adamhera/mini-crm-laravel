<?php

namespace App\Models;

// You are missing this specific line below:
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_info',
        'description',
        'assigned_user_id',
    ];
}