<?php declare(strict_types=1);

/**
 * Test: Drago\Utils\RateLimiter
 */

use Drago\Utils\RateLimiter;
use Nette\Caching\Storages\MemoryStorage;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A subject is allowed until it reaches the limit of its bucket', function () {
	$limiter = new RateLimiter(new MemoryStorage);

	Assert::true($limiter->isAllowed('comment', '10.0.0.1', 2));
	$limiter->hit('comment', '10.0.0.1', 60);
	Assert::true($limiter->isAllowed('comment', '10.0.0.1', 2));
	$limiter->hit('comment', '10.0.0.1', 60);
	Assert::false($limiter->isAllowed('comment', '10.0.0.1', 2));
});


test('Buckets and subjects are counted apart; the subject ignores case and spaces', function () {
	$limiter = new RateLimiter(new MemoryStorage);
	$limiter->hit('sign-in', 'User@Example.com ', 60);

	Assert::false($limiter->isAllowed('sign-in', 'user@example.com', 1));
	Assert::true($limiter->isAllowed('comment', 'user@example.com', 1));
	Assert::true($limiter->isAllowed('sign-in', 'other@example.com', 1));
});


test('A cleared subject starts again', function () {
	$limiter = new RateLimiter(new MemoryStorage);
	$limiter->hit('sign-in', 'user@example.com', 60);
	$limiter->clear('sign-in', 'user@example.com');

	Assert::true($limiter->isAllowed('sign-in', 'user@example.com', 1));
});


test('A finished window is not counted', function () {
	$limiter = new RateLimiter(new MemoryStorage);
	$limiter->hit('comment', '10.0.0.1', 0);

	Assert::true($limiter->isAllowed('comment', '10.0.0.1', 1));
});
