<?php
// tests/SignUpServiceTest.php
declare(strict_types=1);

namespace PlaytestHub\Tests;

use PHPUnit\Framework\TestCase;
use PlaytestHub\Application\SessionNotFound;
use PlaytestHub\Application\SignupService;
use PlaytestHub\Domain\Platform;
use PlaytestHub\Domain\Session;
use PlaytestHub\Domain\Tester;
use PlaytestHub\Infrastructure\InMemorySessionRepository;

final class SignUpServiceTest extends TestCase
{
	public function testSignUpSessionRepository(): void
	{
		$repo = new InMemorySessionRepository();
		$repo->save(new Session(1, 'Menus', Platform::Switch, new \DateTimeImmutable('2026-12-10 10:00'), 4));

		(new SignupService($repo))->signUp(1, new Tester('Dan', 'dan@example.com'));

		$this->assertSame(3, $repo->find(1)?->seatsLeft());
	}


	public function testUnknownSessionThrows(): void
	{
		$this->expectException(SessionNotFound::class);
		(new SignupService(new InMemorySessionRepository()))->signUp(99, new Tester('Dan', 'dan@example.com'));
	}
}
