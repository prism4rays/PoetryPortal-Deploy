<?php

namespace App\Traits;

use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Builder;

trait HasVerificationStatus
{
    public function scopeWithVerificationStatus(
        Builder $query,
        VerificationStatus|string $status
    ): Builder {
        if (is_string($status)) {
            $status = VerificationStatus::from($status);
        }

        return $query->where('verification_status', $status->value);
    }

    public function markUnverified(): bool
    {
        return $this->update([
            'verification_status' => VerificationStatus::Unverified,
        ]);
    }

    public function markInReview(): bool
    {
        return $this->update([
            'verification_status' => VerificationStatus::InReview,
        ]);
    }

    public function markVerified(): bool
    {
        return $this->update([
            'verification_status' => VerificationStatus::Verified,
        ]);
    }

    public function markNeedsCorrection(): bool
    {
        return $this->update([
            'verification_status' => VerificationStatus::NeedsCorrection,
        ]);
    }
}