<?php

declare(strict_types=1);

namespace App\Service\Admin;

final readonly class ApplicationLogReader
{
    public function __construct(
        private string $projectDir,
    ) {
    }

    /**
     * @return array{
     *     path: string,
     *     exists: bool,
     *     levels: array<string, int>,
     *     selectedLevel: string,
     *     entries: list<array{level: string, message: string, datetime: ?string, channel: ?string, context: string, extra: string}>
     * }
     */
    public function read(string $environment, string $selectedLevel = 'all', int $maxLines = 400): array
    {
        $path = sprintf('%s/var/log/%s.log', rtrim($this->projectDir, '/'), $environment);
        $lines = $this->readTailLines($path, $maxLines);

        $entries = [];
        $levels = [
            'critical' => 0,
            'error' => 0,
            'warning' => 0,
            'notice' => 0,
            'info' => 0,
            'debug' => 0,
            'other' => 0,
        ];

        foreach ($lines as $line) {
            $entry = $this->parseLine($line);
            $level = $entry['level'];

            if (!\array_key_exists($level, $levels)) {
                $level = 'other';
            }

            ++$levels[$level];

            if ($selectedLevel !== 'all' && $entry['level'] !== $selectedLevel) {
                continue;
            }

            $entries[] = $entry;
        }

        return [
            'path' => $path,
            'exists' => is_file($path),
            'levels' => $levels,
            'selectedLevel' => $selectedLevel,
            'entries' => array_reverse($entries),
        ];
    }

    /**
     * @return list<string>
     */
    private function readTailLines(string $path, int $maxLines): array
    {
        if (!is_file($path) || !is_readable($path)) {
            return [];
        }

        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (!\is_array($lines)) {
            return [];
        }

        return array_slice($lines, -$maxLines);
    }

    /**
     * @return array{level: string, message: string, datetime: ?string, channel: ?string, context: string, extra: string}
     */
    private function parseLine(string $line): array
    {
        $decoded = json_decode($line, true);

        if (\is_array($decoded)) {
            return [
                'level' => mb_strtolower((string) ($decoded['level_name'] ?? 'other')),
                'message' => (string) ($decoded['message'] ?? ''),
                'datetime' => isset($decoded['datetime']) ? (string) $decoded['datetime'] : null,
                'channel' => isset($decoded['channel']) ? (string) $decoded['channel'] : null,
                'context' => $this->stringifyPayload($decoded['context'] ?? []),
                'extra' => $this->stringifyPayload($decoded['extra'] ?? []),
            ];
        }

        return [
            'level' => 'other',
            'message' => $line,
            'datetime' => null,
            'channel' => null,
            'context' => '',
            'extra' => '',
        ];
    }

    /**
     * @param mixed $payload
     */
    private function stringifyPayload(mixed $payload): string
    {
        if ($payload === [] || $payload === null || $payload === '') {
            return '';
        }

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return \is_string($json) ? $json : '';
    }
}
