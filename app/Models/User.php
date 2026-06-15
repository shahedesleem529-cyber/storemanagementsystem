<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $primaryKey = 'UserID';
    public $timestamps = false;
    
    protected $fillable = [
        'UserName', 'Role', 'LoginInfo'
    ];
    
    protected $hidden = [
        'LoginInfo', 'remember_token',
    ];
    
    // إخبار Laravel بأن يستخدم UserName بدلاً من email
    public function getAuthIdentifierName()
    {
        return 'UserName';
    }
    
    // إخبار Laravel بأن كلمة المرور مخزنة في عمود LoginInfo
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