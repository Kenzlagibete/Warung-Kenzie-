<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = ['no_transaksi', 'total', 'bayar', 'kembalian'];

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
