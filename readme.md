# Drago Utils

Small helpers for Nette applications: an `ArrayHash` that converts itself to an array, conversions
between camelCase and snake_case, and a rate limiter.

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://github.com/drago-ex/utils/blob/main/license)
[![PHP version](https://badge.fury.io/ph/drago-ex%2Futils.svg)](https://badge.fury.io/ph/drago-ex%2Futils)
[![Tests](https://github.com/drago-ex/utils/actions/workflows/tests.yml/badge.svg)](https://github.com/drago-ex/utils/actions/workflows/tests.yml)
[![Coding Style](https://github.com/drago-ex/utils/actions/workflows/coding-style.yml/badge.svg)](https://github.com/drago-ex/utils/actions/workflows/coding-style.yml)

## Requirements

- PHP >= 8.3, < 9
- Nette Framework
- Composer

## Installation

```
composer require drago-ex/utils
```

## ExtraArrayHash

`Drago\Utils\ExtraArrayHash` extends `Nette\Utils\ArrayHash`, for example as a parent of form value classes.

```php
use Drago\Utils\ExtraArrayHash;

$data = ExtraArrayHash::from(['name' => 'John', 'address' => ['city' => 'Prague']]);

// Plain array, nested hashes included: ['name' => 'John', 'address' => ['city' => 'Prague']]
$data->toArray();

// Same, with top-level keys in uppercase (e.g. for Oracle): ['NAME' => 'John', 'ADDRESS' => [...]]
$data->toArrayUpper();
```

## CaseConverter

Converts camelCase or PascalCase to snake_case and snake_case back to camelCase:

```php
use Drago\Utils\CaseConverter;

CaseConverter::snakeCase('versionName');  // version_name
CaseConverter::snakeCase('version2Name'); // version2_name
CaseConverter::snakeCase('HTMLParser');   // html_parser
CaseConverter::snakeCase('userID');       // user_id

CaseConverter::camelCase('version_name'); // versionName
CaseConverter::camelCase('USED_COUNT');   // usedCount
```

## RateLimiter

`Drago\Utils\RateLimiter` counts in the cache how many times a subject (an email, an IP address) did something in
a bucket, in a fixed window that starts with the first hit; it does not depend on the session. The subject is
hashed, so no personal data lands in the cache keys.

```php
use Drago\Utils\RateLimiter;

$limiter = new RateLimiter($storage); // Nette\Caching\Storage

if (!$limiter->isAllowed('comment', $ip, 5)) { // at most 5 times
	// too many
}

$limiter->hit('comment', $ip, 600);  // the window: 10 minutes from the first hit
$limiter->clear('sign-in', $email);  // forget the counts, e.g. after a successful sign-in
```

Register it as a service (`- Drago\Utils\RateLimiter`) only once in a project; a package that cannot be sure
creates its own instance from `Nette\Caching\Storage`, as above.
