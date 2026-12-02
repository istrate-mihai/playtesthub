<?php
// src/Infrastructure/InMemorySessionRepository.php
declare(strict_types=1);

namespace PlaytestHub\Infrastructure;

use PlaytestHub\Domain\Platform;
use PlaytestHub\Domain\Session;
use PlaytestHub\Domain\SessionRepository;

final class InMemorySessionRepository implements SessionRepository
{
	/** @var array<int, Session> */
	private array $sessions = [];

	public function find(int $id): ?Session
	{
		return $this->sessions[$id] ?? null;
	}

	public function save(Session $session): void
	{
		$this->sessions[$session->id] = $session;
	}

	public function upcoming(\DateTimeImmutable $now, ?Platform $platform = null): array
	{
		$result = array_filter(
			$this->sessions,

			static fn(Session $s): bool => $s->startsAt > $now
				&& ($platform === null || $s->platform === $platform), 
		);	
		usort($result, static fn(Session $s, Session $b): int => $s->startsAt <=> $b->startsAt);
		return array_values($result);
	}
}
