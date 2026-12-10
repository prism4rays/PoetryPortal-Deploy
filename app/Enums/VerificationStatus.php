<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case Unverified = 'unverified';
    case InReview = 'in_review';
    case Verified = 'verified';
    case NeedsCorrection = 'needs_correction';

    public function label(): string
    {
        return match ($this) {
            self::Unverified => 'Unverified',
            self::InReview => 'In Review',
            self::Verified => 'Verified',
            self::NeedsCorrection => 'Needs Correction',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}