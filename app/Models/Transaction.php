<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'TransactionID';
    public $timestamps = false;
    
    protected $fillable = [
        'ItemID', 'TransactionType', 'Quantity', 'TransactionDate', 'UserID'
    ];
    
    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID', 'ItemID');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
    
    public function getTransactionDateAttribute($value)
    {
        return $value ? date('Y-m-d H:i', strtotime($value)) : null;
    }
}