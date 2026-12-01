<?php
// src/Domain/Platform.php

declare(strict_types=1);

namespace PlaytestHub\Domain;

enum Platform: string
{
	case Pc = 'pc';
	case PlayStation = 'ps5';
	case Xbox = 'xbox';
	case Switch = 'switch';

	public function label(): string
	{
		return match ($this) {
			self::Pc 			=> 'PC',
			self::PlayStation 	=> 'PlayStation 5',
			self::Xbox 			=> 'Xbox Series',
			self::Switch 		=> 'Nintendo Switch',
		};
	}
}
