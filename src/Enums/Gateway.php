<?php

namespace Fereydooni\MoneyPort\Enums;

enum Gateway: string
{
    case ZARINPAL = 'zarinpal';
    case MELLAT = 'mellat';
    case PARSIAN = 'parsian';
    case SAMAN = 'saman';
    case PASARGAD = 'pasargad';
    case IDPAY = 'idpay';
    case NEXTPAY = 'nextpay';
    case SEPEHR = 'sepehr';
    case SHAPARAK = 'shaparak';
    case BEHPARDAKHT = 'behpardakht';

    public function getDisplayName(): string
    {
        return match($this) {
            self::ZARINPAL => 'Zarinpal',
            self::MELLAT => 'Mellat Bank',
            self::PARSIAN => 'Parsian Bank',
            self::SAMAN => 'Saman Bank',
            self::PASARGAD => 'Pasargad Bank',
            self::IDPAY => 'IDPay',
            self::NEXTPAY => 'NextPay',
            self::SEPEHR => 'Sepehr',
            self::SHAPARAK => 'Shaparak',
            self::BEHPARDAKHT => 'BehPardakht',
        };
    }

    public static function fromString(string $value): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->value === $value) {
                return $case;
            }
        }
        return null;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
