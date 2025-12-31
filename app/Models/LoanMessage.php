<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanMessage extends Model
{
    use HasFactory;
    
    protected $fillable = ['loan_id', 'user_id', 'message'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}