<?php
// src/Domain/AlreadySignedUp.php
declare(strict_types=1);

namespace PlaytestHub\Domain;

final class AlreadySignedUp extends DomainException
{
	public static function for(string $email)
	{
		return new self("{$email} is already signed up.");
	}
}
