<?php
// src/Domain/Session.php
declare(strict_types=1);

namespace PlaytestHub\Domain;

final readonly class Session
{
	//** @param list<Tester> $testers */
	public function __construct(
		public int $id,
		public string $title,
		public Platform $platform,
		public \DateTimeImmutable $startsAt,
		public int $capacity,
		public array $testers = [],
	)
	{
		if ($capacity < 1) {
			throw new \InvalidArgumentException('Capacity must be at least 1.');
		}
	}

	public function seatsLeft(): int
	{
		return $this->capacity - count($this->testers);
	}

	public function isFull(): bool
	{
		return $this->seatsLeft() === 0;
	}

	public function hasTester(string $email): bool
	{
		foreach($this->testers as $tester) {
			if (strcasecmp($tester->email, $email) === 0) {
				return true;
			}
		}
		return false;
	}

	public function withTester(Tester $tester): self
	{
		if ($this->hasTester($tester->email)) {
			throw AlreadySignedUp::for($tester->email);
		}
		if ($this->IsFull()) {
			throw SessionFull::for($this->id);
		}

		return new self(
			$this->id,
			$this->title,
			$this->platform,
			$this->startsAt,
			$this->capacity,
			[...$this->testers, $tester],
		);
	}

	public function withoutTester(string $email): self
	{
		if (!$this->hasTester($email)) {
			throw NotSignedUp::for($email);
		}

		$testers = array_values(
			array_filter(
				$this->testers,
				fn(Tester $t): bool => strcasecmp($t->email, $email) !== 0,
			),
		);

		return new self(
			$this->id,
			$this->title,
			$this->platform,
			$this->startsAt,
			$this->capacity,
			[...$testers],
		);
	}
}
