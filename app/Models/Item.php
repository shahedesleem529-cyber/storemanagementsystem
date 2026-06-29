<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'ItemID';
    public $timestamps = false;
    
    protected $fillable = [
        'ItemName', 'Quantity', 'EntryDate', 'ExpiryDate', 'SupplierID', 'StoreID'
    ];
    
    // ===== العلاقات =====
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'SupplierID', 'SupplierID');
    }
    
    public function store()
    {
        return $this->belongsTo(Store::class, 'StoreID', 'StoreID');
    }
    
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'ItemID', 'ItemID');
    }
    
    public function requests()
    {
        return $this->hasMany(Request::class, 'ItemID', 'ItemID');
    }
    
    // ===== Accessors =====
    public function getEntryDateAttribute($value)
    {
        return $value ? date('Y-m-d', strtotime($value)) : null;
    }
    
    public function getExpiryDateAttribute($value)
    {
        return $value ? date('Y-m-d', strtotime($value)) : null;
    }
    
    // ===== Scopes =====
    public function scopeLowStock($query, $threshold = 10)
    {
        return $query->where('Quantity', '<', $threshold);
    }
    
    public function scopeExpired($query)
    {
        return $query->where('ExpiryDate', '<', now());
    }
    
    public function scopeSearch($query, $search)
    {
        return $query->where('ItemName', 'like', '%' . $search . '%');
    }
}