<?php

define('PASTRY_NAMESPACE', 'http://matco.name/schema/pastry.xsd');

require_once(__DIR__.'/../Logger.php');
require_once(__DIR__.'/../Factory.php');
require_once(__DIR__.'/../Renderer.php');

$GLOBALS['logger'] = new Logger(Logger::LEVEL_WARNING);

final class Test extends Page {

	public string $search = 'one';

	public function action(): void {
		echo 'Success';
	}
}

function check($condition, $message) {
	if(!$condition) {
		throw new RuntimeException($message);
	}
}

//create document
$document = new DOMDocument();
$document->loadXML(<<<XML
<p:form id="literal:search-form" method="literal:post" xmlns:p="http://matco.name/schema/pastry.xsd">
	<p:inputfield id="literal:search-input" name="literal:search" value="search" />
</p:form>
XML);

$result = Renderer::createHTMLDocument();

$factory = Factory::getInstance();
$renderer = new Renderer($factory, $result, null, true, true);

$component = new Test($document, 'test', 'test');
$components = $component->render($renderer, $result->documentElement);

echo $result->saveXML();

$form = $components[0];
$input = $components[1];

//a component and its child share the same reference
check('one' === $component->search, 'Parent must retain its initial value');
check('one' === $input->value, 'Child must receive the initial parent value');

//changing the parent value means the child value is updated as well
$component->search = 'two';
check('two' === $component->search, 'Parent value must be updated');
check('two' === $input->value, 'Child must reflect the updated parent value');

//changing the child value means the parent value is updated as well
$value = &$component->search;
$value = 'three';
$input->value = $value;
check('three' === $input->value, 'Child value must be updated');
check('three' === $component->search, 'Parent must reflect the updated child value');

$data = array('search' => 'four');
$form->retrieveData($data);
check('four' === $input->value, 'Submitted data must update the child value');
echo $component->search.PHP_EOL;
check('four' === $component->search, 'Submitted data must update the parent value');
