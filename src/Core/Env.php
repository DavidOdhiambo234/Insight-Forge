<?php
declare(strict_types=1);
namespace App\Core;

/**
 * Loads a .env file once per request and serves values through Env::get().
 * Lines look like: KEY=value
 * Blank lines, "# comments" and lines without "=" are ignored.
 * Values wrapped in single or double quotes have the quotes stripped.
 */
final class Env
{
    /** @var array<string,string>|null */
    private static ?array $vars = null;

    public static function get(string $key, string $default = ''): string
    {
        self::load();
        return self::$vars[$key] ?? $default;
    }

    private static function load(): void
    {
        if (self::$vars !== null) {
            return;          // already loaded this request
        }

        self::$vars = [];

        // .env lives at the project root, two levels up from src/Core/
        $path = dirname(__DIR__, 2) . '/.env';
        if (!is_file($path)) {
            return;          // no .env → all gets return their defaults
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));

            // Strip optional surrounding quotes
            if (strlen($val) >= 2) {
                $first = $val[0];
                $last  = $val[strlen($val) - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $val = substr($val, 1, -1);
                }
            }

            self::$vars[$key] = $val;
        }
    }
}