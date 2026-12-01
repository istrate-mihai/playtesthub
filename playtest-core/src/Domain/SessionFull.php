<?php
// src/Domain/SessionFull.php
declare(strict_types=1);

namespace PlaytestHub\Domain;

final class SessionFull extends DomainException
{
	public static function for(int $sessionId): self
	{
		return new self("Session {$sessionId} is full.");
	}
}
