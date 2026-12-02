<?php
// src/Application/SignupService.php
declare(strict_types=1);

namespace PlaytestHub\Application;

use PlaytestHub\Domain\Session;
use PlaytestHub\Domain\SessionRepository;
use PlaytestHub\Domain\Tester;

final readonly class SignupService
{
	public function __construct(private SessionRepository $sessions)
	{

	}

	public function signUp(int $sessionId, Tester $tester): Session
	{
		$session = $this->sessions->find($sessionId) ?? throw SessionNotFound::withId($sessionId);

		$updated = $session->withTester($tester);
		$this->sessions->save($updated);

		return $updated;
	}
}
