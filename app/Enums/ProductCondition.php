<?php

namespace App\Enums;

enum ProductCondition : string
{
    case NEW = 'new';
    case USED = 'used';
    case REFURBISHED = 'refurbished';


    public function label(): string
    {
        return match ($this) {
            self::NEW => 'Neuf',
            self::USED => 'Occasion',
            self::REFURBISHED => 'Reconditionné',
        };
    }
}
