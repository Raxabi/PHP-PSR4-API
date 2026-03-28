<?php
namespace DotEnv;

class Environment {
    public static function load(string $directory = __DIR__): bool {
        $path = "$directory/.env";
        $file = fopen($path, "r");

        if (!$file)
            return false;
    
        $line = null;
        while (!feof($file)) {
            $line = trim(fgets($file));
            $replacement = preg_replace('/#.*$/', "", $line);
            if ($replacement === "")
                continue;

            $replacement = preg_replace("/[\"']/", "", $replacement);

            // The replacement is the result of deleting all characters following a hashtag (#).
            putenv($replacement);
        }

        return true;
    }

    public static function get(string $key): string | false {
        return getenv($key);
    }

    public static function set(string $key, string $value): bool {
        return putenv("$key=$value");
    }
}
