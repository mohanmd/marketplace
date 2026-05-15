<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployerProfile extends Model
{
    protected $fillable = [
        'user_id', 
        'company_name', 
        'phone', 
        'emirates_id_front', 
        'emirates_id_back', 
        'verification_status', 
        'rejection_reason'
    ];
}
