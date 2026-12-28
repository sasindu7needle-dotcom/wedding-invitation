<?php

namespace App\Enums;

/**
 * Which side of the couple a guest belongs to. The label is admin-only;
 * guests only see their own side's name first.
 */
enum GuestSide: string
{
    case Bride = 'bride';
    case Groom = 'groom';

    /**
     * The couple in the order a guest sees them: their own side first,
     * or the bride first when the guest has no side.
     *
     * @return array<int, self>
     */
    public static function coupleOrder(?self $side): array
    {
        return $side === self::Groom ? [self::Groom, self::Bride] : [self::Bride, self::Groom];
    }

    public function label(): string
    {
        return match ($this) {
            self::Bride => "Bride's side",
            self::Groom => "Groom's side",
        };
    }
}
