<?php

namespace App\Enums;

enum SongGenre: string
{
    case Pop = 'Pop / Rock';
    case Rock = 'Rock';
    case Jazz = 'Jazz';
    case Blues = 'Blues';
    case Country = 'Country / Folk';
    case Electronic = 'Electronic / Dance';
    case HipHop = 'HipHop / Rap';
    case RnB = 'RnB';
    case Reggae = 'Reggae';
    case Soul = 'Soul';
    case Funk = 'Funk';
    case Disco = 'Disco';
    case Latin = 'Latin';
    case Classical = 'Classical';

    public function label(): string
    {
        return match ($this) {
            self::Pop => 'Pop / Rock',
            self::Country => 'Country / Folk',
            self::Electronic => 'Electronic / Dance',
            self::HipHop => 'HipHop / Rap',
            default => $this->name,
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pop => '#ff6384',
            self::Rock => '#343a40',
            self::Jazz => '#6f42c1',
            self::Blues => '#007bff',
            self::Country => '#ffc107',
            self::Electronic => '#00bcd4',
            self::HipHop => '#795548',
            self::RnB => '#8d6e63',
            self::Reggae => '#4caf50',
            self::Soul => '#e91e63',
            self::Funk => '#ff9800',
            self::Disco => '#9c27b0',
            self::Latin => '#f44336',
            self::Classical => '#607d8b',
        };
    }
}
