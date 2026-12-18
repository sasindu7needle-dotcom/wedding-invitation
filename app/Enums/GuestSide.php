<?php

namespace App\Enums;

/**
 * Which side of the couple a guest belongs to. Admin-only: never shown to guests.
 */
enum GuestSide: string
{
    case Bride = 'bride';
    case Groom = 'groom';

    public function label(): string
    {
        return match ($this) {
            self::Bride => "Bride's side",
            self::Groom => "Groom's side",
        };
    }
}
