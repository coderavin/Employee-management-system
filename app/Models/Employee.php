<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'name',
        'email',
        'mobile_number',
        'department',
        'stipend',
        'photo'
    ];

    protected $casts = [
        'stipend' => 'decimal:2'
    ];

    // Generate auto-increment employee ID
    public static function generateEmployeeId()
    {
        $prefix = 'EMP';
        $year = date('Y');
        $month = date('m');

        // Get the last employee ID
        $lastEmployee = self::orderBy('id', 'desc')->first();

        if ($lastEmployee && $lastEmployee->employee_id) {
            $lastId = intval(substr($lastEmployee->employee_id, -4));
            $newId = str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newId = '0001';
        }

        return "{$prefix}{$year}{$month}{$newId}";
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (empty($employee->employee_id)) {
                $employee->employee_id = self::generateEmployeeId();
            }
        });
    }
}
