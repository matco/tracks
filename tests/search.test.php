<?php

//run with: php tests/search.test.php
require_once(__DIR__.'/../components/Component.php');
require_once(__DIR__.'/../pages/Page.php');
require_once(__DIR__.'/../pages/Player.php');
require_once(__DIR__.'/../Datacontext.php');

class QueryCaptured extends RuntimeException {
}

class SearchConnection {

	public array $queries = [];

	public function quote($value) {
		return "'".str_replace("'", "''", $value)."'";
	}

	public function query($sql) {
		$this->queries[] = $sql;
		//stop before rendering, without a real database or DOM
		throw new QueryCaptured();
	}
}

class ConnectionProvider {

	public static SearchConnection $connection;

	public static function getConnection() {
		return self::$connection;
	}
}

class SearchContext extends Datacontext {

	public function __construct() {
		$this->mapping = ['File' => 'files'];
	}
}

ConnectionProvider::$connection = new SearchConnection();
$GLOBALS['datacontext'] = new SearchContext();
$player = (new ReflectionClass(Player::class))->newInstanceWithoutConstructor();
$_SESSION['authenticated'] = true;
foreach([
	['name; invalid', 'asc', 10, 0], ['name', 'asc, invalid', 10, 0],
	['path', 'asc', 10, 0], ['name', 'asc', '10 OFFSET 1', 0],
	['name', 'asc', 0, 0], ['name', 'asc', 101, 0],
	['name', 'asc', 10, -1], ['name', 'asc', 10, '1 OR 1'],
	['name', 'asc', 1.5, 0], ['name', 'asc', 10, PHP_INT_MAX],
] as $args) {
	try {
		$player->search('example', ...$args);
		throw new RuntimeException('Invalid search was accepted');
	}
	catch(InvalidArgumentException $e) {
		if(http_response_code() !== 400) {
			throw new RuntimeException('Expected HTTP 400');
		}
	}
}
if(ConnectionProvider::$connection->queries) {
	throw new RuntimeException('Invalid requests must not access the database');
}
foreach(['name', 'playcount', 'note'] as $column) {
	foreach(['asc', 'desc'] as $direction) {
		try {
			$player->search("It's music", $column, $direction, '10', '0');
		}
		catch(QueryCaptured $e) {
		}
		$sql = end(ConnectionProvider::$connection->queries);
		$expected = "SELECT * FROM files WHERE name LIKE '%It''s music%' ORDER BY $column $direction LIMIT 10";
		if($sql !== $expected) {
			throw new RuntimeException('Unexpected search SQL: '.$sql);
		}
	}
}
try {
	$player->search('', 'name', 'asc', '100', '20');
}
catch(QueryCaptured $e) {
}
if(!str_ends_with(end(ConnectionProvider::$connection->queries), 'LIMIT 100 OFFSET 20')) {
	throw new RuntimeException('Valid pagination must be preserved');
}
echo "Search tests passed\n";
