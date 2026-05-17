<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $table = 'salaries';
    protected $primaryKey = 'id';

    protected $fillable = [
        'employee_name',
        'position',
        'basic_salary',
        'entry_date'
    ];
}
