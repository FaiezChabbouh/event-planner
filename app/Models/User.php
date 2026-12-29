<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'phone']; // 'role' volontairement exclu
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function events() { return $this->hasMany(Event::class); }
    public function registeredEvents() { return $this->belongsToMany(Event::class, 'registrations')->withTimestamps(); }
}
