<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $fillable = ['transaction_code','book_id','return_date','total_fine','book_status'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
