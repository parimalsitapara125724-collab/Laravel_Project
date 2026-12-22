<?php

namespace App\Support;

/**
 * Red-cell blood group compatibility (who may give to whom).
 * Used only to WIDEN a search when staff ask for it. The medical team always confirms the match.
 */
class BloodGroups
{
    // recipient => donor groups that are compatible for red blood cells
    private const DONORS_FOR = [
        'O-' => ['O-'],
        'O+' => ['O-', 'O+'],
        'A-' => ['O-', 'A-'],
        'A+' => ['O-', 'O+', 'A-', 'A+'],
        'B-' => ['O-', 'B-'],
        'B+' => ['O-', 'O+', 'B-', 'B+'],
        'AB-' => ['O-', 'A-', 'B-', 'AB-'],
        'AB+' => ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'],
    ];

    /** Blood groups whose donors can give to a patient of $recipient. Exact group first. */
    public static function donorGroupsFor(string $recipient, bool $includeCompatible): array
    {
        if (! $includeCompatible || ! isset(self::DONORS_FOR[$recipient])) {
            return [$recipient];
        }

        $groups = self::DONORS_FOR[$recipient];
        usort($groups, fn ($a, $b) => ($b === $recipient) <=> ($a === $recipient));

        return $groups;
    }
}
