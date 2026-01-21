<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class department extends Model
{
    use HasFactory;
    
    protected $table = 'departments'; 
    protected $fillable = [
        'department_name',
        'status',
        'department_code',
        'university_id'
    ];
    public function programs()
    {
        return $this->hasMany(program::class, 'dept_id', 'id');
    }

}