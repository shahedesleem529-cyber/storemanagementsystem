<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'SupplierID';
    public $timestamps = false;
    
    protected $fillable = [
        'SupplierName', 'ContactInfo'
    ];
    
    protected $casts = [
        'SupplierID' => 'integer',
    ];
    
    public function items()
    {
        return $this->hasMany(Item::class, 'SupplierID', 'SupplierID');
    }
}