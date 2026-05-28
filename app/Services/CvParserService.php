<?php

namespace App\Services;

use Smalot\PdfParser\Parser;

class CvParserService
{
    // Ordered so longer/more-specific phrases are matched before shorter ones
    private const SECTION_HEADERS = [
        'summary' => [
            'Professional Summary', 'Career Objective', 'Personal Statement',
            'Summary', 'About', 'Profile', 'Objective', 'Ringkasan', 'Profil',
        ],
        'experience' => [
            'Professional Experience', 'Work Experience', 'Employment History',
            'Career History', 'Work History', 'Experience',
            'Pengalaman Kerja', 'Pengalaman',
        ],
        'education' => [
            'Educational Background', 'Academic Background', 'Academic Qualifications',
            'Education', 'Pendidikan',
        ],
        'skills' => [
            'Technical Skills', 'Core Competencies', 'Core Skills', 'Key Skills',
            'Top Skills', 'Skills', 'Competencies',
            'Keahlian', 'Kemampuan', 'Kompetensi',
        ],
        'languages' => ['Language Skills', 'Language Proficiency', 'Languages', 'Bahasa'],
        'certifications' => [
            'Licenses & Certifications', 'Professional Certifications',
            'Certifications', 'Certificates', 'Credentials',
            'Sertifikasi', 'Sertifikat',
        ],
    ];

    private const LEVEL_MAP = [
        'native or bilingual' => 'native',
        'full professional' => 'fluent',
        'professional working' => 'fluent',
        'limited working' => 'conversational',
        'elementary' => 'basic',
        'bilingual' => 'native',
        'native' => 'native',
        'fluent' => 'fluent',
        'advanced' => 'fluent',
        'intermediate' => 'conversational',
        'conversational' => 'conversational',
        'basic' => 'basic',
        'beginner' => 'basic',
        'penutur asli' => 'native',
        'fasih' => 'fluent',
        'percakapan' => 'conversational',
        'dasar' => 'basic',
    ];

    // ─── Public ──────────────────────────────────────────────────────────────

    public function parseFile(string $filePath): array
    {
        try {
            $pdf = (new Parser)->parseFile($filePath);
            $text = $pdf->getText();
        } catch (\Throwable) {
            return $this->emptyResult();
        }

        return $this->extract($text);
    }

    public function getRawText(string $filePath): string
    {
        try {
            return (new Parser)->parseFile($filePath)->getText();
        } catch (\Throwable) {
            return '';
        }
    }

    // ─── Core ────────────────────────────────────────────────────────────────

    private function extract(string $raw): array
    {
        $text = $this->normalize($raw);
        $lines = $this->getLines($text);
        $sections = $this->splitIntoSections($text);

        return [
            'display_name' => $this->extractName($lines),
            'title' => $this->extractTitle($lines),
            'bio' => $this->cleanBio($sections['summary'] ?? ''),
            'experience' => $this->parseExperience($sections),
            'education' => $this->parseEducation($sections),
            'skills' => $this->parseSkills($sections),
            'languages' => $this->parseLanguages($sections),
            'certifications' => $this->parseCertifications($sections),
        ];
    }

    private function normalize(string $text): string
    {
        // Unify line endings
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        // Remove bullet characters, keep text
        $text = preg_replace('/^[\x{2022}\x{25AA}\x{25CF}\x{25E6}▪•\-–]\s*/um', '', $text);
        // Collapse 3+ blank lines to 2
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        return $text;
    }

    private function getLines(string $text): array
    {
        return array_values(array_filter(
            array_map('trim', explode("\n", $text)),
            fn ($l) => strlen($l) > 0
        ));
    }

    // ─── Name & Title ────────────────────────────────────────────────────────

    private function extractName(array $lines): string
    {
        $inContactBlock = false;

        foreach ($lines as $line) {
            // LinkedIn starts with "Contact" block — skip it
            if (strtolower($line) === 'contact') {
                $inContactBlock = true;

                continue;
            }

            if ($inContactBlock) {
                // Contact block ends when we hit a known section or a name-like line
                if ($this->isSectionHeader($line)) {
                    $inContactBlock = false;

                    continue;
                }
                if ($this->looksLikeContactInfo($line)) {
                    continue;
                }
                $inContactBlock = false;
            }

            if ($this->isSectionHeader($line)) {
                continue;
            }
            if ($this->looksLikeContactInfo($line)) {
                continue;
            }
            if ($this->looksLikeMetaLine($line)) {
                continue;
            }

            // A name: letters + spaces/hyphens/apostrophes, 2–60 chars
            if (preg_match('/^[\p{L}\s\'\-\.]{2,60}$/u', $line)) {
                return $line;
            }
        }

        return '';
    }

    private function extractTitle(array $lines): string
    {
        $nameFound = false;

        foreach ($lines as $line) {
            // Skip the "Contact" block entirely
            if (strtolower($line) === 'contact') {
                continue;
            }
            if ($this->looksLikeContactInfo($line)) {
                continue;
            }

            if ($this->isSectionHeader($line)) {
                break;
            }

            if (! $nameFound) {
                if (preg_match('/^[\p{L}\s\'\-\.]{2,60}$/u', $line)) {
                    $nameFound = true;
                }

                continue;
            }

            // Title: not contact info, not too long
            if (! $this->looksLikeContactInfo($line) && strlen($line) > 3 && strlen($line) < 200) {
                // Remove trailing location like "Software Engineer | Jakarta"
                return preg_replace('/\s*\|\s*.+$/', '', $line);
            }
        }

        return '';
    }

    private function looksLikeContactInfo(string $line): bool
    {
        return (bool) preg_match(
            '/^(https?:\/\/|www\.|linkedin\.com|github\.com|@|\+\d|\d{3}[-. ]|\d{10,}|[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,})/i',
            $line
        );
    }

    private function looksLikeMetaLine(string $line): bool
    {
        // "Name (LinkedIn)" or "(LinkedIn)" or credential IDs
        return (bool) preg_match('/\(LinkedIn\)|\(Twitter\)|Credential ID|Portfolio/i', $line);
    }

    // ─── Section Splitting ───────────────────────────────────────────────────

    private function isSectionHeader(string $line): bool
    {
        $t = trim($line);
        foreach (self::SECTION_HEADERS as $headers) {
            foreach ($headers as $h) {
                if (strcasecmp($t, $h) === 0) {
                    return true;
                }
            }
        }

        return false;
    }

    private function getTypeForHeader(string $header): ?string
    {
        $t = trim($header);
        foreach (self::SECTION_HEADERS as $type => $headers) {
            foreach ($headers as $h) {
                if (strcasecmp($t, $h) === 0) {
                    return $type;
                }
            }
        }

        return null;
    }

    private function splitIntoSections(string $text): array
    {
        // Build pattern: header must be on its own line (optional surrounding whitespace)
        $allPhrases = [];
        foreach (self::SECTION_HEADERS as $headers) {
            foreach ($headers as $h) {
                $allPhrases[] = preg_quote($h, '/');
            }
        }
        // Sort by length descending so "Licenses & Certifications" beats "Certifications"
        usort($allPhrases, fn ($a, $b) => strlen($b) - strlen($a));

        $pattern = '/^\s*('.implode('|', $allPhrases).')\s*$/im';
        preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);

        $sectionOffsets = [];
        foreach ($matches as $match) {
            $matchFull = $match[0][0];
            $matchText = trim($match[1][0]);
            $endOfLine = $match[0][1] + strlen($matchFull);
            $type = $this->getTypeForHeader($matchText);
            if ($type && ! isset($sectionOffsets[$type])) {
                $sectionOffsets[$type] = $endOfLine;
            }
        }

        $allOffsets = array_values($sectionOffsets);
        sort($allOffsets);

        $sections = [];
        foreach ($sectionOffsets as $type => $startOffset) {
            $endOffset = strlen($text);
            foreach ($allOffsets as $off) {
                if ($off > $startOffset && $off < $endOffset) {
                    $endOffset = $off;
                }
            }
            $sections[$type] = trim(substr($text, $startOffset, $endOffset - $startOffset));
        }

        return $sections;
    }

    // ─── Bio ─────────────────────────────────────────────────────────────────

    private function cleanBio(string $raw): string
    {
        // Remove the first line if it just repeats the section name
        $lines = $this->getLines($raw);
        if (! empty($lines) && $this->isSectionHeader($lines[0])) {
            array_shift($lines);
        }

        return implode("\n", $lines);
    }

    // ─── Experience ──────────────────────────────────────────────────────────

    private function parseExperience(array $sections): array
    {
        if (empty($sections['experience'])) {
            return [];
        }

        $lines = $this->getLines($sections['experience']);
        $entries = [];
        $current = null;
        $descBuf = [];

        $flushCurrent = function () use (&$current, &$descBuf, &$entries) {
            if ($current) {
                $current['description'] = implode(' ', $descBuf);
                $entries[] = $current;
            }
            $current = null;
            $descBuf = [];
        };

        foreach ($lines as $line) {
            // Date range line — attach to current entry
            if ($this->isDateRange($line)) {
                if ($current) {
                    [$start, $end] = $this->parseDateRange($line);
                    $current['start'] = $start;
                    $current['end'] = $end;
                }

                continue;
            }

            // "Company · Employment Type" pattern
            if (str_contains($line, '·') && $current) {
                $parts = array_map('trim', explode('·', $line));
                if (empty($current['company'])) {
                    $current['company'] = $parts[0];
                }

                continue;
            }

            // Duration line like "3 yrs 5 mos" — skip
            if (preg_match('/^\d+\s+(yr|year|mo|month|mos|tahun|bulan)/i', $line)) {
                continue;
            }

            // Location line (short, no digits, follows date or company)
            // We don't store location, just skip
            if ($current && empty($current['start']) && preg_match('/^[A-Z][a-z]+,\s+[A-Z]/', $line)) {
                continue;
            }

            // New title: short, starts uppercase/letter, not a sentence
            if (
                strlen($line) < 120 &&
                preg_match('/^\p{Lu}/u', $line) &&
                ! preg_match('/[.!?]$/', $line) &&
                ! $this->looksLikeContactInfo($line)
            ) {
                $flushCurrent();
                $current = ['title' => $line, 'company' => '', 'start' => '', 'end' => '', 'description' => ''];
            } else {
                // Descriptive text
                if ($current) {
                    $descBuf[] = $line;
                }
            }
        }
        $flushCurrent();

        return array_values(array_filter(
            array_map(fn ($e) => [
                'title' => $e['title'] ?? '',
                'company' => $e['company'] ?? '',
                'start_year' => $e['start'] ?? '',
                'end_year' => $e['end'] ?? '',
                'description' => $e['description'] ?? '',
            ], $entries),
            fn ($e) => ! empty($e['title'])
        ));
    }

    private function isDateRange(string $line): bool
    {
        return (bool) preg_match(
            '/\b(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec|January|February|March|April|May|June|July|August|September|October|November|December|\d{4})\b.{0,5}[-–—].{0,5}(Present|Now|Current|Sekarang|\d{4}|Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)/i',
            $line
        );
    }

    private function parseDateRange(string $line): array
    {
        // Extract years
        preg_match_all('/\b(\d{4})\b/', $line, $years);
        $start = $years[1][0] ?? '';
        $end = $years[1][1] ?? '';

        if (preg_match('/present|now|current|sekarang/i', $line)) {
            $end = 'Sekarang';
        }

        // If no 4-digit year found for start, try month name + year
        if (empty($start)) {
            preg_match('/(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+(\d{4})/i', $line, $m);
            $start = $m[1] ?? '';
        }

        return [$start, $end];
    }

    // ─── Education ───────────────────────────────────────────────────────────

    private function parseEducation(array $sections): array
    {
        if (empty($sections['education'])) {
            return [];
        }

        $lines = $this->getLines($sections['education']);
        $entries = [];
        $current = null;

        foreach ($lines as $line) {
            // Year line
            if (preg_match('/^\d{4}\s*[-–—]\s*(\d{4}|Present|Sekarang)/i', $line) || preg_match('/^\d{4}$/', $line)) {
                if ($current) {
                    preg_match_all('/\b(\d{4})\b/', $line, $years);
                    $current['year'] = end($years[1]);
                }

                continue;
            }

            // Field / degree line (comes after institution)
            if ($current && empty($current['field'])) {
                $current['field'] = $line;

                continue;
            }

            if ($current) {
                $entries[] = $current;
            }
            $current = ['institution' => $line, 'field' => '', 'year' => ''];
        }
        if ($current) {
            $entries[] = $current;
        }

        return array_values(array_filter(
            array_map(fn ($e) => [
                'institution' => $e['institution'] ?? '',
                'field' => $e['field'] ?? '',
                'graduation_year' => $e['year'] ?? '',
            ], $entries),
            fn ($e) => ! empty($e['institution'])
        ));
    }

    // ─── Skills ──────────────────────────────────────────────────────────────

    private function parseSkills(array $sections): array
    {
        if (empty($sections['skills'])) {
            return [];
        }

        $lines = $this->getLines($sections['skills']);
        $skills = [];

        foreach ($lines as $line) {
            if ($this->isSectionHeader($line)) {
                continue;
            }
            // Sub-headers like "Technical Skills:" — skip
            if (preg_match('/^[\w\s]+:$/', $line)) {
                continue;
            }
            if (strlen($line) > 80) {
                continue;
            }

            // Comma-separated list
            if (str_contains($line, ',')) {
                foreach (array_map('trim', explode(',', $line)) as $part) {
                    if ($part !== '') {
                        $skills[] = ['name' => $part, 'level' => 'Menengah'];
                    }
                }
            } elseif (strlen($line) >= 2) {
                $skills[] = ['name' => $line, 'level' => 'Menengah'];
            }
        }

        // Deduplicate
        $seen = [];

        return array_values(array_filter($skills, function ($s) use (&$seen) {
            $key = strtolower($s['name']);
            if (isset($seen[$key])) {
                return false;
            }

            return $seen[$key] = true;
        }));
    }

    // ─── Languages ───────────────────────────────────────────────────────────

    private function parseLanguages(array $sections): array
    {
        if (empty($sections['languages'])) {
            return [];
        }

        $lines = $this->getLines($sections['languages']);
        $languages = [];
        $current = null;

        foreach ($lines as $line) {
            $level = $this->detectLevel($line);

            if ($level !== null) {
                // This line IS a level description
                if ($current) {
                    $languages[] = ['lang' => $current, 'level' => $level];
                    $current = null;
                }
            } else {
                // This line is a language name
                if ($current) {
                    // Previous lang had no level detected
                    $languages[] = ['lang' => $current, 'level' => 'conversational'];
                }
                $current = $line;
            }
        }
        if ($current) {
            $languages[] = ['lang' => $current, 'level' => 'conversational'];
        }

        return $languages;
    }

    private function detectLevel(string $line): ?string
    {
        $lower = strtolower($line);
        // Match longer phrases first
        $sorted = self::LEVEL_MAP;
        uksort($sorted, fn ($a, $b) => strlen($b) - strlen($a));
        foreach ($sorted as $pattern => $level) {
            if (str_contains($lower, $pattern)) {
                return $level;
            }
        }
        // LinkedIn wraps level in parentheses: "English (Native or Bilingual)"
        if (preg_match('/\(([^)]+)\)/i', $line, $m)) {
            $inner = strtolower($m[1]);
            foreach ($sorted as $pattern => $level) {
                if (str_contains($inner, $pattern)) {
                    return $level;
                }
            }
        }

        return null;
    }

    // ─── Certifications ──────────────────────────────────────────────────────

    private function parseCertifications(array $sections): array
    {
        if (empty($sections['certifications'])) {
            return [];
        }

        $lines = $this->getLines($sections['certifications']);
        $entries = [];
        $current = null;

        foreach ($lines as $line) {
            // Issuer line: "Org · Issued Month Year" or "Credential ID: …"
            if (str_contains($line, '·') || preg_match('/^Issued|Credential ID/i', $line)) {
                if ($current) {
                    $parts = explode('·', $line);
                    if (empty($current['issuer'])) {
                        $current['issuer'] = trim($parts[0]);
                    }
                    if (isset($parts[1])) {
                        preg_match('/\b([A-Za-z]+ \d{4}|\d{4})\b/', $parts[1], $m);
                        $current['year'] = $m[1] ?? '';
                    }
                }

                continue;
            }

            if ($current) {
                $entries[] = $current;
            }
            $current = ['name' => $line, 'issuer' => '', 'year' => ''];
        }
        if ($current) {
            $entries[] = $current;
        }

        return array_values(array_filter($entries, fn ($e) => ! empty($e['name'])));
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function emptyResult(): array
    {
        return [
            'display_name' => '',
            'title' => '',
            'bio' => '',
            'experience' => [],
            'education' => [],
            'skills' => [],
            'languages' => [],
            'certifications' => [],
        ];
    }
}
