<?php

/**
 * Application Bootstrapper (Composer-optional, PHP 7.4+ compatible)
 *
 * Loads Composer autoloader and vlucas/phpdotenv when vendor/ is installed,
 * or falls back to a built-in PSR-4 autoloader (App\ -> application/) and
 * lightweight .env loader so the project runs directly on XAMPP PHP 7.4+.
 */

$projectRoot = dirname(__DIR__);
$composerAutoload = $projectRoot . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

if (is_file($composerAutoload)) {
	require_once $composerAutoload;
} else {
	require_once __DIR__ . DIRECTORY_SEPARATOR . 'helpers' . DIRECTORY_SEPARATOR . 'app_helper.php';

	spl_autoload_register(static function (string $class): void {
		$prefix = 'App\\';
		$len = strlen($prefix);

		if (strncmp($prefix, $class, $len) !== 0) {
			return;
		}

		$relativeClass = substr($class, $len);
		$file = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

		if (is_file($file)) {
			require_once $file;
		}
	});
}

if (class_exists('Dotenv\\Dotenv')) {
	Dotenv\Dotenv::createImmutable($projectRoot)->safeLoad();
} else {
	$envFile = $projectRoot . DIRECTORY_SEPARATOR . '.env';
	if (is_file($envFile) && is_readable($envFile)) {
		$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		if (is_array($lines)) {
			foreach ($lines as $line) {
				$trimmed = trim($line);
				if ($trimmed === '' || $trimmed[0] === '#') {
					continue;
				}

				$eqPos = strpos($trimmed, '=');
				if ($eqPos === false) {
					continue;
				}

				$name = trim(substr($trimmed, 0, $eqPos));
				$value = trim(substr($trimmed, $eqPos + 1));

				if ($name === '') {
					continue;
				}

				if (strlen($value) >= 2) {
					$first = $value[0];
					$last = $value[strlen($value) - 1];
					if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
						$value = substr($value, 1, -1);
					}
				}

				if (!array_key_exists($name, $_ENV) && !array_key_exists($name, $_SERVER) && getenv($name) === false) {
					$_ENV[$name] = $value;
					$_SERVER[$name] = $value;
					@putenv($name . '=' . $value);
				}
			}
		}
	}
}
