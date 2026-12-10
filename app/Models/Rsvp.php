<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'whatsapp',
        'attendance',
        'guest_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
        ];
    }

    /**
     * A human-friendly pass number for the digital VIP ticket.
     */
    public function passNumber(): string
    {
        return 'Light-2026-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Whether the guest has confirmed their attendance.
     */
    public function isConfirmed(): bool
    {
        return $this->attendance === 'yes';
    }
}
