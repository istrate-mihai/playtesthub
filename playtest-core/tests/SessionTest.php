<?php
// tests/SessionTest.php
declare(strict_types=1);

namespace PlaytestHub\Tests;

use PHPUnit\Framework\TestCase;
use PlaytestHub\Domain\Platform;
use PlaytestHub\Domain\Session;
use PlaytestHub\Domain\Tester;
use PlaytestHub\Domain\AlreadySignedUp;
use PlaytestHub\Domain\SessionFull;
use PlaytestHub\Domain\NotSignedUp;

final class SessionTest extends TestCase
{
	private function session(int $capacity = 2): Session
	{
		return new Session(1, 'Combat feel', Platform::Pc, new \DateTimeImmutable('2026-12-10 10:00'), $capacity);
	}

	public function testNewSessionHasAllSeatsLeft(): void
	{
		$this->assertSame(2, $this->session()->seatsLeft());
	}

	public function testSignUpReturnsNewSessionAndKeepsOriginalUnchanged(): void
	{
		$original = $this->session();
		$updated = $original->withTester(new Tester('Ana', 'ana@example.com'));

		$this->assertSame(1, $updated->seatsLeft());
		$this->assertSame(2, $original->seatsLeft());
	}

	public function testCannotSignUpTwiceWithSameEmail(): void
	{
		$this->expectException(AlreadySignedUp::class);

		$this->session()
			->withTester(new Tester('Ana', 'ana@example.com'))
			->withTester(new Tester('Ana B.', 'ANA@example.com'));
	}

	public function testCannotSignUpWhenFull(): void
	{
		$this->expectException(SessionFull::class);
		$this->session(1)
			->withTester(new Tester('Ana', 'ana@example.com'))
			->withTester(new Tester('Dan', 'dan@example.com'));
	}

	public function testCancellingFreesTheSeat(): void
	{
		$session = $this->session()->withTester(new Tester('Ana', 'ana@example.com'));
		$updated = $session->withoutTester('ana@example.com');

		$this->assertSame(2, $updated->seatsLeft());
		$this->assertFalse($updated->hasTester('ana@example.com'));
	}

	public function testCannotCancelSomeoneWhoIsNotSignedUp(): void
	{
		$this->expectException(NotSignedUp::class);
		$this->session()->withoutTester('ghost@exaxmple.com');
	}
}
