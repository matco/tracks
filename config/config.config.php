<?php
//read a configuration option from an environment variable, falling back to the provided default value
//the value is cast to the type of the default value
function config_env(string $name, $default) {
	$value = getenv($name);
	if($value === false) {
		return $default;
	}
	if(is_bool($default)) {
		return filter_var($value, FILTER_VALIDATE_BOOLEAN);
	}
	if(is_int($default)) {
		return (int) $value;
	}
	return $value;
}

//initialize config variable used to store all configuration options
$config = array();

//database connection
$config['db']['type'] = config_env('DB_TYPE', 'mysql');
$config['db']['host'] = config_env('DB_HOST', 'localhost');
$config['db']['port'] = config_env('DB_PORT', '3306');
$config['db']['user'] = config_env('DB_USER', 'root');
$config['db']['password'] = config_env('DB_PASSWORD', 'root');
$config['db']['base'] = config_env('DB_BASE', 'tracks');

$config['log']['file'] = config_env('LOG_FILE', 'logs'.DIRECTORY_SEPARATOR.'tracks.log');
$config['log']['file_level'] = config_env('LOG_FILE_LEVEL', 2);
$config['log']['db_level'] = config_env('LOG_DB_LEVEL', 2);

$config['debug_style'] = config_env('DEBUG_STYLE', 'background-color: white; color: black; font-family: monospace; font-size: 0.8rem; padding: 1rem;');
$config['debug']['db'] = config_env('DEBUG_DB', false);
$config['debug']['http'] = config_env('DEBUG_HTTP', false);

$config['start_page'] = config_env('START_PAGE', 'Home');
$config['preserve_comment'] = config_env('PRESERVE_COMMENT', true);
$config['preserve_cdata'] = config_env('PRESERVE_CDATA', true);
$config['preserve_space'] = config_env('PRESERVE_SPACE', false);
$config['format_output'] = config_env('FORMAT_OUTPUT', false);
