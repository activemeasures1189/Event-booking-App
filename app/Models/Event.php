<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title','description','starts_at','location','capacity','organiser_id'];

    protected $casts = [
        'starts_at' => 'datetime',
    ];

    public function organiser() {
        return $this->belongsTo(User::class, 'organiser_id');
    }
    public function isUpcoming()
{
    return $this->starts_at > now();
}

public function spotsRemaining()
{
    return $this->capacity - $this->bookings()->count();
}

public function bookings()
{
    return $this->hasMany(Booking::class);
}
public function waitlist()
{
    return $this->hasMany(Waitlist::class);
}
public function waitlists()
{
    return $this->hasMany(\App\Models\Waitlist::class);
}


}
