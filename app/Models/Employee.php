<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
    'name',
    'dni',
    'email',
    'position',
    'biometric_code',
    'cellphone',
    'birthday',
    'start_date',
];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
