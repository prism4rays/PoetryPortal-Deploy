<?php
namespace App\Enums;

enum PoetryLayoutType: string
{
    case Auto = 'auto';
    case FardSher = 'fard_sher';
    case Ghazal = 'ghazal';
    case Rubai = 'rubai';
    case Qita = 'qita';
    case Musaddas = 'musaddas';
    case Mukhammas = 'mukhammas';
    case Nazm = 'nazm';
    case Haiku = 'haiku';
    case Mahiya = 'mahiya';
    case Tappay = 'tappay';

    public function label(): string
    {
        return match ($this) {
            self::Auto => 'Automatic (use poetry genre)',
            self::FardSher => 'Sher / Individual Couplet',
            self::Ghazal => 'Ghazal',
            self::Rubai => 'Rubai',
            self::Qita => 'Qita',
            self::Musaddas => 'Musaddas (Six-line Stanza)',
            self::Mukhammas => 'Mukhammas (Five-line Stanza)',
            self::Nazm => 'Nazm (Paband / Azad)',
            self::Haiku => 'Haiku',
            self::Mahiya => 'Mahiya',
            self::Tappay => 'Tappay',
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
