<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'start_date', 'end_date', 'capacity', 'price', 'category_id', 'image'];
    protected $casts = ['start_date' => 'datetime', 'end_date' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function participants() { return $this->belongsToMany(User::class, 'registrations')->withTimestamps(); }
}
