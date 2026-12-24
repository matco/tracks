<?php

//run with: php tests/actions.test.php
require_once(__DIR__.'/../components/Component.php');
require_once(__DIR__.'/../pages/Page.php');
require_once(__DIR__.'/../pages/Player.php');
require_once(__DIR__.'/../components/Border.php');
require_once(__DIR__.'/../components/Login.php');
require_once(__DIR__.'/../Response.php');

class Logger {

	const LEVEL_INFO = 3;
	const TYPE_USER = 1;

	public function addLog(...$args) {
	}
}

class User {

	public static function authenticate($login, $password) {
		return (object) ['login' => $login, 'firstname' => 'Guest'];
	}
}

class ActionReached extends RuntimeException {
}

class ActionContext {

	public function getObject($name, $id) {
		throw new ActionReached();
	}
}

class File {

	public static function count() {
		throw new ActionReached();
	}
}

class ConnectionProvider {

	public static function getConnection() {
		throw new ActionReached();
	}
}

$GLOBALS['logger'] = new Logger();
$GLOBALS['datacontext'] = new ActionContext();
$player = (new ReflectionClass(Player::class))->newInstanceWithoutConstructor();
$border = (new ReflectionClass(Border::class))->newInstanceWithoutConstructor();
$login = (new ReflectionClass(Login::class))->newInstanceWithoutConstructor();
$actions = [
	'provide' => [1],
	'search' => ['example', 'name', 'asc', 10, 0],
	'random' => [],
	'vote' => [1, 4],
];
foreach([[], ['authenticated' => false]] as $session) {
	$_SESSION = $session;
	foreach($actions as $action => $args) {
		$denied = false;
		http_response_code(200);
		try {
			$player->{$action}(...$args);
		}
		catch(ActionReached $e) {
			throw new RuntimeException('Anonymous action accessed application data');
		}
		catch(Exception $e) {
			$denied = http_response_code() === 403 && $e->getMessage() === 'Please sign in first';
		}
		if(!$denied) {
			throw new RuntimeException('Anonymous action must be denied: '.$action);
		}
	}
}
$_SESSION['authenticated'] = true;
foreach($actions as $action => $args) {
	$reached = false;
	try {
		$player->{$action}(...$args);
	}
	catch(ActionReached $e) {
		$reached = true;
	}
	if(!$reached) {
		throw new RuntimeException('Authenticated action must reach application data: '.$action);
	}
}
$login->login = 'guest';
$login->password = 'example';
$login->authenticate();
if($_SESSION['user']->login !== 'guest') {
	throw new RuntimeException('Login must work');
}
$border->logout();
if($_SESSION['authenticated']) {
	throw new RuntimeException('Logout must work');
}
echo "Action tests passed\n";
