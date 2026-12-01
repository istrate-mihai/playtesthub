<?php
// src/Domain/Tester.php
declare(strict_types=1);

namespace PlaytestHub\Domain;

final readonly class Tester
{
	public function __construct(
		public string $name,
		public string $email,
	)
	{
		if (trim($name) === '') {
			throw new \InvalidArgumentException('Tester name is required');
		}

		if (trim($email) === '') {
			throw new \InvalidArgumentException("Invalid email: {$email}"); 
		}
	}
}
