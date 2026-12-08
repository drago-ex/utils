# Agent Guide

Use this file as package-specific guidance when working in this repository. Keep changes aligned with the existing public API, project conventions, and supported PHP range.

## Package Overview
- **Package**: `drago-ex/utils`
- **Type**: library
- **Purpose**: Extended ArrayHash with additional methods for converting data to arrays, including support for uppercase keys; case conversion; a rate limiter in the cache.
- **PHP**: >=8.3 <9
- **Runtime dependencies**: nette/utils (^4.0), nette/caching (^3.3)
- **License**: MIT

## Repository Layout
- `src/`: package source code.
- `tests/`: automated tests.
- `.github/`: CI workflows; keep their PHP versions and commands consistent with Composer and the package scripts.
- `composer.json`: package metadata, dependency constraints, autoloading, and available Composer scripts.

## Key Parts
- `ExtraArrayHash::toArray()` converts nested hashes recursively; `toArrayUpper()` uppercases top-level keys.
- `CaseConverter::snakeCase()` handles digits and acronyms (`version2Name` becomes `version2_name`, `HTMLParser` becomes `html_parser`). `camelCase()` is its reverse for snake_case column names (`used_count` becomes `usedCount`); input without an underscore stays as it is.
- `RateLimiter` (fixed window in the cache, namespace `drago.rateLimiter`, subject hashed with sha256 after `trim` + lowercase): a project registers it as a service at most once, because a second registration of the same class breaks autowiring; a package that cannot be sure creates its own instance from `Nette\Caching\Storage`.

## Dependencies

Composer constraints describe the package contract. Before changing integration behavior, inspect the source and the actual call sites in this package; do not infer runtime usage solely from dependency declarations.
Development dependencies include nette/bootstrap (^3.2), nette/tester (^2.5), tracy/tracy (^2.10), phpstan/phpstan-nette (^2.0).

## Essential Commands

```bash
composer tester                 # tester tests -s
composer phpstan                # phpstan analyse
```

## Conventions & Rules

- Preserve backward compatibility unless the task explicitly permits a breaking change. Check callers and public signatures before changing behavior.
- Follow the existing PHP style: strict types, explicit parameter and return types, tabs for indentation, and single-quoted strings where practical. Match nearby code when a convention is unclear.
- Keep package-specific configuration, resources, and migrations in their established directories. Do not edit generated or consuming-project files without confirming they are part of this repository’s intended output.
- Add or update focused tests for behavioral changes when this package has a runnable test setup. Do not invent test commands; use only the scripts and configuration present here.
- Update README examples and Composer metadata when a public API or supported requirement changes.
