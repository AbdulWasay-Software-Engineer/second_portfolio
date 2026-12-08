<?php
/**
 * Content repository.
 * Reads everything from MySQL; falls back to config/seed.php when the
 * database is unreachable or not installed yet (so the site never breaks).
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function get_content(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $seed = require __DIR__ . '/../config/seed.php';
    $pdo  = db();

    if (!$pdo) {
        return $cache = $seed;
    }

    try {
        $profile = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
        if (!$profile) {
            return $cache = $seed;
        }

        $roles = json_decode((string) ($profile['roles'] ?? '[]'), true);
        $profile['roles'] = (is_array($roles) && $roles) ? $roles : $seed['profile']['roles'];

        return $cache = [
            'profile'    => $profile,
            'skills'     => $pdo->query('SELECT * FROM skills ORDER BY sort_order ASC, id ASC')->fetchAll(),
            'services'   => $pdo->query('SELECT * FROM services ORDER BY sort_order ASC, id ASC')->fetchAll(),
            'projects'   => $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll(),
            'experience' => $pdo->query('SELECT * FROM experience ORDER BY sort_order ASC, id ASC')->fetchAll(),
            'education'  => $pdo->query('SELECT * FROM education ORDER BY sort_order ASC, id ASC')->fetchAll(),
        ];
    } catch (Throwable $e) {
        return $cache = $seed;
    }
}

/** True when the database is live and seeded. */
function db_ready(): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }
    try {
        $pdo->query('SELECT 1 FROM profile LIMIT 1');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

/** Absolute-ish path check for the profile photo. */
function profile_photo_exists(string $relative): bool
{
    return $relative !== '' && is_file(__DIR__ . '/../' . ltrim($relative, '/'));
}
