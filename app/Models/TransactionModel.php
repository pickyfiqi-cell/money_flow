<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionModel extends Model
{
    protected $table = 'transaction';
    protected $primaryKey = 'id_transaction';
    protected $fillable = ['id_user', 'transaction_type', 'amount', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

}

