<?php
// src/Application/SessionNotFound.php

namespace PlaytestHub\Application;

use PlaytestHub\Domain\DomainException;

final class SessionNotFound extends DomainException
{
	public static function withId(int $id): self
	{
		return new self("Session {$id} odes not exist.");
	}
}
