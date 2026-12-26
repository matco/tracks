<?php
/**
 * Session management class, used to override the default session storage mechanism and store the sessions in the database
 * @package core
 */
class DatabaseSessionHandler implements SessionHandlerInterface, SessionIdInterface, SessionUpdateTimestampHandlerInterface {
	public function __construct() {
	}

	public function __destruct() {
	}

	private function getConnection() {
		return ConnectionProvider::getConnection();
	}

	public function open(string $path, string $name): bool {
		//PHP has not necessarily generated a session ID yet; create rows in write()
		return true;
	}

	public function create_sid(): string {
		return session_create_id();
	}

	public function validateId(string $session_id): bool {
		$session_id = $this->getConnection()->quote($session_id);
		try {
			$results = $this->getConnection()->query(sprintf('SELECT COUNT(session_id) FROM sessions WHERE session_id = %s', $session_id));
			return $results->fetchFirstColumn() > 0;
		}
		catch(PDOException $e) {
			$GLOBALS['logger']->addLog(Logger::LEVEL_SEVERE, Logger::TYPE_DB, __METHOD__, null, 'Error when validating session - Error n°'.$e->getCode().' - '.$e->getMessage());
			return false;
		}
	}

	public function updateTimestamp(string $session_id, string $session_data): bool {
		return $this->write($session_id, $session_data);
	}

	public function write(string $session_id, string $session_data): bool {
		$session_id = $this->getConnection()->quote($session_id);
		$session_data = $this->getConnection()->quote($session_data);
		try {
			$this->getConnection()->exec(sprintf(
				'INSERT INTO sessions(session_id, session_data, session_last_modified) VALUES(%s, %s, NOW()) ON DUPLICATE KEY UPDATE session_data = %s, session_last_modified = NOW()',
				$session_id, $session_data, $session_data));
			return true;
		}
		catch(PDOException $e) {
			$GLOBALS['logger']->addLog(Logger::LEVEL_SEVERE, Logger::TYPE_DB, __METHOD__, null, 'Error when writing session - Error n°'.$e->getCode().' - '.$e->getMessage());
			return false;
		}
	}

	public function close(): bool {
		return true;
	}

	public function read(string $session_id): string|false {
		$session_id = $this->getConnection()->quote($session_id);
		try {
			$results = $this->getConnection()->query(sprintf('SELECT session_data FROM sessions WHERE session_id = %s', $session_id));
			$result = $results->fetchFirstColumn();
			return $result === null || $result === false ? '' : $result;
		}
		catch(PDOException $e) {
			$GLOBALS['logger']->addLog(Logger::LEVEL_SEVERE, Logger::TYPE_DB, __METHOD__, null, 'Error when reading session - Error n°'.$e->getCode().' - '.$e->getMessage());
			return false;
		}
	}

	public function destroy(string $session_id): bool {
		$session_id = $this->getConnection()->quote($session_id);
		try {
			$this->getConnection()->exec(sprintf('DELETE FROM sessions WHERE session_id = %s', $session_id));
			return true;
		}
		catch(PDOException $e) {
			$GLOBALS['logger']->addLog(Logger::LEVEL_SEVERE, Logger::TYPE_DB, __METHOD__, null, 'Error when closing session - Error n°'.$e->getCode().' - '.$e->getMessage());
			return false;
		}
	}

	public function gc(int $max_lifetime): int|false {
		//if sessions haven't been modified for 1440s, this function is executed
		try {
			return $this->getConnection()->exec("DELETE FROM sessions WHERE session_last_modified < DATE_SUB(NOW(), INTERVAL $max_lifetime SECOND)");
		}
		catch(PDOException $e) {
			$GLOBALS['logger']->addLog(Logger::LEVEL_SEVERE, Logger::TYPE_DB, __METHOD__, null, 'Error when cleaning sessions - Error n°'.$e->getCode().' - '.$e->getMessage());
			return false;
		}
	}

	public function logged() {
		try {
			$results = $this->getConnection()->query("SELECT COUNT(session_id) FROM sessions");
			return $results->fetchFirstColumn();
		}
		catch(PDOException $e) {
			$GLOBALS['logger']->addLog(Logger::LEVEL_SEVERE, Logger::TYPE_DB, __METHOD__, null, 'Error when reading session - Error n°'.$e->getCode().' - '.$e->getMessage());
			return false;
		}
	}
}
