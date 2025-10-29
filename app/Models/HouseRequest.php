<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HouseRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'house_id',
        'name',
        'email',
        'phone',
        'message',
        'subject',
    ];

    public function house()
    {
        return $this->belongsTo(House::class);
    }
}
