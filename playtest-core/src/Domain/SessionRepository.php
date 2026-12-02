<?php
// src/Domain/SessionRepository.php
declare(strict_types=1);

namespace PlaytestHub\Domain;

interface SessionRepository
{
	public function find(int $id): ?Session;

	public function save(Session $sesssion): void;

	//** @return list<Session> */
	public function upcoming(\DateTimeImmutable $now, ?Platform $platform = null): array;	
}
