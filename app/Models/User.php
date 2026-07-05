<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;
    
    protected $primaryKey = 'UserID';
    public $timestamps = false;
    
    protected $fillable = [
        'UserName', 'Role', 'LoginInfo'
    ];
    
    protected $hidden = [
        'LoginInfo', 'remember_token',
    ];
    
    protected $casts = [
        'UserID' => 'integer',
    ];
    
    public function getAuthPassword()
    {
        return $this->LoginInfo;
    }
    
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'UserID', 'UserID');
    }
    
    public function requests()
    {
        return $this->hasMany(Request::class, 'UserID', 'UserID');
    }
}