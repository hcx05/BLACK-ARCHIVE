<?php

namespace App\Content;

/**
 * Read-only access to the language content pack baked into this image.
 *
 * The Dockerfile copies content/{LANG}.php to config/roster_content.php at
 * build time; nothing here ever looks at a request locale. The Dependent
 * Status Index is a fixed, in-memory list - the same batch of closed cases
 * OCPA can legally disclose the existence of. Internal transfer and
 * disposition detail lives on other systems entirely.
 */
final class RosterContent
{
    private array $pack;

    public function __construct(string $projectDir)
    {
        $this->pack = require $projectDir.'/config/roster_content.php';
    }

    public function str(): array
    {
        return $this->pack['str'];
    }

    public function nav(): array
    {
        return $this->pack['nav'];
    }

    public function services(): array
    {
        return $this->pack['services'];
    }

    public function tipOfTheDay(): string
    {
        $tips = $this->pack['tips'];

        return $tips[(int) date('j') % count($tips)];
    }

    /** @return list<array<string, string>> */
    public function dependentIndex(): array
    {
        return $this->pack['index'];
    }

    /** Exact case_ref match only - no substring, no filesystem or DB access. */
    public function findCase(string $caseRef): ?array
    {
        foreach ($this->pack['index'] as $record) {
            if ($record['case_ref'] === $caseRef) {
                return $record;
            }
        }

        return null;
    }

    /** Case-insensitive substring match over name, colony and case reference. */
    public function search(string $query): array
    {
        $needle = mb_strtolower(trim($query));
        if ($needle === '') {
            return [];
        }

        return array_values(array_filter(
            $this->pack['index'],
            static fn (array $r): bool => str_contains(
                mb_strtolower($r['name'].' '.$r['colony'].' '.$r['case_ref']),
                $needle,
            ),
        ));
    }
}
