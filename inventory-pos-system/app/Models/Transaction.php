<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'reference_type',
        'reference_id',
        'amount',
        'description',
        'transaction_date',
    ];

    public function reference()
    {
        return $this->morphTo();
    }
}
