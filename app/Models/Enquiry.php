<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'booked' => 'Booked', 'closed' => 'Closed'];

    protected $fillable = ['name', 'phone', 'email', 'event_type', 'event_date', 'city', 'budget', 'message', 'source', 'status', 'notes'];

    protected $casts = ['event_date' => 'date'];
}
