<?php
// tests/PdoSessionRepositoryTest.php
declare(strict_types=1);

namespace PlaytestHub\Tests;

use PHPUnit\Framework\TestCase;
use PlaytestHub\Domain\Platform;
use PlaytestHub\Domain\Session;
use PlaytestHub\Domain\Tester;
use PlaytestHub\Infrastructure\PdoSessionRepository;

final class PdoSessionRepositoryTest extends TestCase
{
	private PdoSessionRepository $repo;
	protected function setUp(): void
	{
		$pdo = new \PDO('sqlite::memory:');
		$pdo->exec((string) file_get_contents(__DIR__ . '/../database/schema.sql'));
		$this->repo = new PdoSessionRepository($pdo);
	}

	public function testSavedSessionComesBackWithItsTesters(): void
	{
		$session = (new Session(7, 'Onboarding', Platform::Xbox, new \DateTimeImmutable('2026-12-12'), 3))
			->withTester(new Tester('Ana', 'ana@example.com'));
		
		$this->repo->save($session);
		$loaded = $this->repo->find(7);
		$this->assertNotNull($loaded);
		$this->assertSame(Platform::Xbox, $loaded->platform);
		$this->assertSame(2, $loaded->seatsLeft());
	}

	public function testUpcomingFiltersByDateAndPlatformAndSorts(): void
	{
		$now = new \DateTimeImmutable('2026-12-01 09:00');
		$this->repo->save(new Session(1, 'Past', Platform::Pc, new \DateTimeImmutable('2026-11-20 10:00'), 5));
		$this->repo->save(new Session(2, 'Later PC', Platform::Pc, new \DateTimeImmutable('2026-12-20 10:00'), 5));
		$this->repo->save(new Session(3, 'Sooner PC', Platform::Pc, new \DateTimeImmutable('2026-12-05 10:00'), 5));
		$this->repo->save(new Session(4, 'Switch', Platform::Switch, new \DateTimeImmutable('2026-12-06 10:00'), 5));
	
		$titles = array_map(static fn(Session $s): string => $s->title, $this->repo->upcoming($now, Platform::Pc));
		$this->assertSame(['Sooner PC', 'Later PC'], $titles);
	}
}
