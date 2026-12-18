<?php

namespace App\Models;

use Database\Factories\TicketRegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'phone', 'category', 'quantity', 'user_id'])]
class TicketRegistration extends Model
{
    /** @use HasFactory<TicketRegistrationFactory> */
    use HasFactory;

    /**
     * The (simulated) concert shown at the top of the login and ticket pages.
     *
     * @var array<string, string>
     */
    public const EVENT = [
        'title' => 'Sing Along Pop Night 2027',
        'venue' => 'Istora Senayan, Jakarta',
        'date' => 'Sabtu, 23 Januari 2027, 19.00 WIB',
    ];

    /**
     * Available ticket categories.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'festival' => 'Festival — Rp750.000',
        'tribune' => 'Tribun — Rp1.000.000',
        'vip' => 'VIP — Rp2.500.000',
    ];
}
