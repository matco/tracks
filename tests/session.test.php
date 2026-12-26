<?php

require_once(__DIR__.'/../DatabaseSessionHandler.php');

class SessionConnection {

	public int $count = 0;
	public string $query;

	public function quote($value) {
		return "'".str_replace("'", "''", $value)."'";
	}

	public function query($query) {
		$this->query = $query;
		return $this;
	}

	public function fetchFirstColumn() {
		return $this->count;
	}
}

class ConnectionProvider {

	public static SessionConnection $connection;

	public static function getConnection() {
		return self::$connection;
	}
}

class TestSessionHandler extends DatabaseSessionHandler {

	public array $written = [];
	public bool $success = true;

	public function write(string $session_id, string $session_data): bool {
		$this->written = [$session_id, $session_data];
		return $this->success;
	}
}

function check($condition, $message) {
	if(!$condition) {
		throw new RuntimeException($message);
	}
}

ConnectionProvider::$connection = new SessionConnection();
$handler = new TestSessionHandler();
check($handler instanceof SessionIdInterface, 'Handler must support session ID generation');
check($handler instanceof SessionUpdateTimestampHandlerInterface, 'Handler must support validation and timestamp updates');
check($handler->create_sid() !== '', 'Session ID generation must return an ID');
check(!$handler->validateId('missing'), 'Unknown session IDs must be rejected');
ConnectionProvider::$connection->count = 1;
check($handler->validateId('existing'), 'Existing session IDs must be accepted');
check(ConnectionProvider::$connection->query === "SELECT COUNT(session_id) FROM sessions WHERE session_id = 'existing'", 'Validation must query the supplied ID');
check($handler->updateTimestamp('existing', 'data'), 'Timestamp updates must persist session data');
check($handler->written === ['existing', 'data'], 'Timestamp updates must pass the ID and data to write');
$handler->success = false;
check(!$handler->updateTimestamp('existing', 'data'), 'Timestamp updates must report write failures');

echo "Session callback tests passed\n";
