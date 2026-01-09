<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'email',
        'phone',
        'status',
    ];

    /**
     * A client can have many orders
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
