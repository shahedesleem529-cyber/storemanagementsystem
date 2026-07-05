<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'StoreID';
    public $timestamps = false;
    
    protected $fillable = [
        'StoreName', 'Location', 'ManagerName', 'ContactInfo'
    ];
    
    protected $casts = [
        'StoreID' => 'integer',
    ];
    
    public function items()
    {
        return $this->hasMany(Item::class, 'StoreID', 'StoreID');
    }
}