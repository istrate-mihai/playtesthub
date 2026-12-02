<?php
// src/Infrastructure/PdoSessionRepository.php
declare(strict_types= 1);

namespace PlaytestHub\Infrastructure;

use PDO;
use PlaytestHub\Domain\Platform;
use PlaytestHub\Domain\Session;
use PlaytestHub\Domain\SessionRepository;
use PlaytestHub\Domain\Tester;

final readonly class PdoSessionRepository implements SessionRepository
{
	public function __construct(private PDO $pdo)
	{
		$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	}

	public function find(int $id): ?Session
	{
		$stmt = $this->pdo->prepare("SELECT * FROM sessions WHERE id = :id");
		$stmt->execute([
			'id' => $id,
		]);
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		
		if ($row === false) {
			return null;
		}

		return $this->hydrate([$row])[0];
	}

	public function save(Session $session): void
	{
		$this->pdo->beginTRansaction();
		try {
			$this->pdo->prepare(
				'
					INSERT INTO sessions (id, title, platform, starts_at, capacity)
					VALUES (:id, :title, :platform, :starts_at, :capacity)
					ON CONFLICT (id) DO UPDATE SET title = excluded.title, platform = excluded.platform,
					starts_at = excluded.starts_at, capacity = excluded.capacity
				'
			)
			->execute([
				'id' 		=> $session->id,
				'title' 	=> $session->title,
				'platform' 	=> $session->platform->value,
				'starts_at' => $session->startsAt->format('Y-m-d H:i:s'),
				'capacity' 	=> $session->capacity,
			]);

			$this->pdo->prepare('DELETE FROM signups WHERE session_id = :id')->execute(['id' => $session->id]);
			$insert = $this->pdo->prepare('INSERT INTO signups (session_id, name, email) VALUES (:sid, :name, :email)');

			foreach ($session->testers as $tester) {
				$insert->execute([
					'sid' => $session->id,
					'name' => $tester->name,
					'email' => $tester->email,
				]);
			}

			$this->pdo->commit();
		}
		catch (\Throwable $e) {
			$this->pdo->rollBack();
			throw $e;
		}
	}

	public function upcoming(\DateTimeImmutable $now, ?Platform $platform = null): array
	{
		$sql = 'SELECT * FROM sessions WHERE starts_at > :now';
        $params = ['now' => $now->format('Y-m-d H:i:s')];
        if ($platform !== null) {
            $sql .= ' AND platform = :platform';
            $params['platform'] = $platform->value;
        }
        $sql .= ' ORDER BY starts_at';
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute($params);

		return $this->hydrate($stmt->fetchAll(PDO::FETCH_ASSOC));
	}

	/**
	 * @param list<array<string, mixed>> $rows
	 * @return list<Session>
	 * 
	*/
	private function hydrate(array $rows): array
	{
		if ($rows === []) {
			return [];
		}

		$ids = array_map(static fn(array $r): int => (int) $r['id'], $rows);
		$placeholders = implode(',', array_fill(0, count($ids), '?'));
		$stmt = $this->pdo->prepare("SELECT session_id, name, email FROM signups WHERE session_id IN ({$placeholders})");
		$stmt->execute($ids);

		$testersBySession = [];
		foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $s) {
			$testersBySession[(int) $s['session_id']][] = new Tester($s['name'], $s['email']);
		}
		return array_map(static fn (array $r): Session => new Session(
			(int) $r['id'],
			$r['title'],
			Platform::from($r['platform']),
			new \DateTimeImmutable($r['starts_at']),
			(int) $r['capacity'],
			$testersBySession[(int) $r['id']] ?? [],),
			$rows,
		);
	}
} 
