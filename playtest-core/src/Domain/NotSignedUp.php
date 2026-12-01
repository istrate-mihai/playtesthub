<?php
// src/Domain/NotSignedUp.php
declare(strict_types=1);

namespace PlaytestHub\Domain;

final class NotSignedUp extends DomainException
{
	public static function for(string $email)
	{
		return new self("{$email} is not signed up.");
	}
}
