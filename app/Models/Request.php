<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;
    
    protected $table = 'requests';
    protected $primaryKey = 'RequestID';
    public $timestamps = false;
    
    protected $fillable = [
        'DepartmentName', 'ItemID', 'RequestedQuantity', 'Status', 'RequestDate', 'UserID'
    ];
    
    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID', 'ItemID');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}