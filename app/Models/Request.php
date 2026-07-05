<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Request extends Model
{
    use HasFactory;
    
    protected $table = 'requests';
    protected $primaryKey = 'RequestID';
    public $timestamps = false;
    
    protected $fillable = [
        'DepartmentName', 'ItemID', 'RequestedQuantity', 
        'Status', 'RequestDate', 'UserID'
    ];
    
    protected $casts = [
        'RequestID' => 'integer',
        'ItemID' => 'integer',
        'RequestedQuantity' => 'integer',
        'RequestDate' => 'datetime',
        'UserID' => 'integer',
    ];
    
    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID', 'ItemID');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
    
    public function getRequestDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d H:i') : null;
    }
    
    public function getStatusArabicAttribute()
    {
        return [
            'Pending' => 'قيد الانتظار',
            'Approved' => 'تمت الموافقة',
            'Rejected' => 'مرفوض'
        ][$this->Status] ?? $this->Status;
    }
    
    public function scopePending($query)
    {
        return $query->where('Status', 'Pending');
    }
    
    public function scopeApproved($query)
    {
        return $query->where('Status', 'Approved');
    }
    
    public function scopeRejected($query)
    {
        return $query->where('Status', 'Rejected');
    }
}