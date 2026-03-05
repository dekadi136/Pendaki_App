<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Climbing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'residence',
        'ticket_id',
        'group_id',
        'status',
        'check_in_date',
        'check_out_date',
        'ticket_counter_id',
    ];

    protected $casts = [
        'check_in_date' => 'datetime',
        'check_out_date' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // Climbing milik 1 Ticket
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    // Climbing milik 1 Group (optional)
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // Climbing diselesaikan oleh 1 TicketCounter
    public function ticketCounter()
    {
        return $this->belongsTo(TicketCounter::class);
    }
}