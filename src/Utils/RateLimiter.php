<?php declare(strict_types=1);

namespace Drago\Utils;

use Nette\Caching\Cache;
use Nette\Caching\Storage;
use Nette\Utils\Strings;
use Throwable;
use function is_array;


/**
 * Fixed-window counters kept in the cache, independent of the user's session: how many times a subject (an email,
 * an IP address) did something in a bucket (a sign-in, a comment). The subject is hashed, so no personal data lands in
 * the cache keys.
 */
readonly class RateLimiter
{
	private const string CacheNamespace = 'drago.rateLimiter';

	private Cache $cache;


	public function __construct(Storage $storage)
	{
		$this->cache = new Cache($storage, self::CacheNamespace);
	}


	/**
	 * The subject has done it fewer than $max times in the current window.
	 * @throws Throwable
	 */
	public function isAllowed(string $bucket, string $subject, int $max): bool
	{
		return $this->count($bucket, $subject) < $max;
	}


	/**
	 * Counts one more time; the window of $window seconds starts with the first hit and is not extended by later ones.
	 * @throws Throwable
	 */
	public function hit(string $bucket, string $subject, int $window): void
	{
		$key = $this->key($bucket, $subject);
		$now = time();
		$data = $this->cache->load($key);

		if (!is_array($data) || $data['until'] <= $now) {
			$data = ['count' => 0, 'until' => $now + $window];
		}

		$data['count']++;
		$this->cache->save($key, $data, [Cache::Expire => $data['until'] - $now]);
	}


	/** Forgets the counts of the subject in the bucket, e.g. after a successful sign-in. */
	public function clear(string $bucket, string $subject): void
	{
		$this->cache->remove($this->key($bucket, $subject));
	}


	/** @throws Throwable */
	private function count(string $bucket, string $subject): int
	{
		$data = $this->cache->load($this->key($bucket, $subject));
		return is_array($data) && $data['until'] > time()
			? (int) $data['count']
			: 0;
	}


	private function key(string $bucket, string $subject): string
	{
		return $bucket . ':' . hash('sha256', Strings::lower(trim($subject)));
	}
}
