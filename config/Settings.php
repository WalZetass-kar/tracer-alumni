<?php
/**
 * Global Settings Management Engine
 * Provides static in-memory caching for zero redundant queries.
 */

require_once __DIR__ . '/Database.php';

class SettingsManager {
    private static ?array $cache = null;

    public static function loadAll(): array {
        if (self::$cache === null) {
            try {
                $db = \Config\Database::getConnection();
                $stmt = $db->query("SELECT `key`, `value`, `category`, `description` FROM `settings`");
                self::$cache = [];
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    self::$cache[$row['key']] = $row['value'];
                }
            } catch (\Throwable $e) {
                error_log("SettingsManager::loadAll error: " . $e->getMessage());
                self::$cache = [];
            }
        }
        return self::$cache;
    }

    public static function get(string $key, string $default = ''): string {
        $all = self::loadAll();
        return $all[$key] ?? $default;
    }

    public static function set(string $key, string $value): bool {
        try {
            $db = \Config\Database::getConnection();
            $stmt = $db->prepare("INSERT INTO `settings` (`key`, `value`) VALUES (:k, :v) ON DUPLICATE KEY UPDATE `value` = :v2, `updated_at` = NOW()");
            $res = $stmt->execute([
                'k'  => $key,
                'v'  => $value,
                'v2' => $value
            ]);
            if ($res) {
                if (self::$cache !== null) {
                    self::$cache[$key] = $value;
                }
                return true;
            }
        } catch (\Throwable $e) {
            error_log("SettingsManager::set error: " . $e->getMessage());
        }
        return false;
    }

    public static function setMultiple(array $pairs): bool {
        $success = true;
        foreach ($pairs as $key => $val) {
            if (!self::set((string)$key, (string)$val)) {
                $success = false;
            }
        }
        return $success;
    }

    public static function clearCache(): void {
        self::$cache = null;
    }
}

/**
 * Global helper function to retrieve any setting value.
 */
function getSetting(string $key, string $default = ''): string {
    return SettingsManager::get($key, $default);
}

/**
 * Global helper function to get all settings as key => value map.
 */
function getAllSettings(): array {
    return SettingsManager::loadAll();
}

/**
 * Global helper function to update a single setting.
 */
function updateSetting(string $key, string $value): bool {
    return SettingsManager::set($key, $value);
}
