<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function loans()
    {
        return $this->hasMany(BookLoan::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
