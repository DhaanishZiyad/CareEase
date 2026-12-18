<?php

namespace App\Support;

/**
 * Per-session study settings, set by the researcher via /study/session.
 *
 * participant()  - participant code such as "P01" (null if not set)
 * condition()    - "adaptive" or "static" (null if not set)
 * adaptive()     - whether the adaptive layer is on for this session. Falls back
 *                  to the global ADAPTIVE_MODE_ENABLED setting when no condition
 *                  has been chosen for the session.
 */
class Study
{
    public static function participant(): ?string
    {
        return session('study.participant');
    }

    public static function condition(): ?string
    {
        return session('study.condition');
    }

    public static function adaptive(): bool
    {
        return match (self::condition()) {
            'adaptive' => true,
            'static'   => false,
            default    => (bool) config('accessibility.adaptive_mode_enabled', true),
        };
    }
}
