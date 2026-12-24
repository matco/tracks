<?php

//run with: php tests/datacontext.test.php
require_once(__DIR__.'/../models/Model.php');
require_once(__DIR__.'/../Datacontext.php');

class TestModel extends Model {
}

class TestStatement {

	private array $rows;

	public function __construct(array $rows) {
		$this->rows = $rows;
	}

	public function fetchFirstRow() {
		return array_shift($this->rows);
	}

	public function fetch($mode) {
		return array_shift($this->rows);
	}
}

class TestConnection {

	public array $queries = [];
	public array $rows = [['id' => 7, 'name' => 'Original']];

	public function query($sql) {
		$this->queries[] = $sql;
		return new TestStatement($this->rows);
	}

	public function quote($value) {
		return "'".str_replace("'", "''", (string) $value)."'";
	}

	public function exec($sql) {
		$this->queries[] = $sql;
		return 1;
	}
}

class TestContext extends Datacontext {

	public TestConnection $connection;

	public function __construct() {
		$this->mapping = ['TestModel' => 'test_models'];
		$this->connection = new TestConnection();
	}

	public function getConnection() {
		return $this->connection;
	}
}

function check($condition, $message) {
	if(!$condition) {
		throw new RuntimeException($message);
	}
}

foreach(['id', 'property', 'list'] as $lookup) {
	$context = new TestContext();
	$model = match($lookup) {
		'id' => $context->getObject('TestModel', 7),
		'property' => $context->getObjectFromProperty('TestModel', 'name', 'Original'),
		'list' => $context->getObjects('TestModel', null, null, null, 10, 0)[0],
	};
	check($model->getState() === Model::STATE_SYNC, "$lookup must hydrate a synchronized model");
	check(!array_key_exists('state', $model->properties), 'State must not become a database column');
	$model->name = 'Changed';
	check($model === $context->getObjectFromProperty('TestModel', 'id', 7), 'Property lookup must preserve identity');
	check($model === $context->getObjects('TestModel', null, null, null, 10, 0)[0], 'List lookup must preserve identity');
	check($model->name === 'Changed', 'Repeated queries must preserve pending changes');
	$model->commit();
	check(str_starts_with(end($context->connection->queries), 'UPDATE test_models SET '), 'Existing models must update, not insert');
	check($model->getState() === Model::STATE_SYNC, 'Committed model must be synchronized');
}

echo "Datacontext tests passed\n";
