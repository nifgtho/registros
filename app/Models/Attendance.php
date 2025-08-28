<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'checked_in_at',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime', // ✅ Aquí el cambio
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
