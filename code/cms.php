<?php
include_once 'functions.php';

am_var('live', endsWith(__DIR__,'-live')); // TODO: || !endsWith(__DIR__,'_qa')
am_var('local', $local = $_SERVER['HTTP_HOST'] ==='localhost');

bootstrap(array(
	'name' => 'Interlink Shipping and Clearing',
	'safeName' => 'iscindia',
	'byline' => 'Synonymous with Quality and Speed',
	'contact_mobile' => 'tel:+91-444246460',
	'contact_email' => 'mailto:bala@iscindia.net?subject=enquiry regarding shipping',

	'version' => [ 'id' => '2', 'date' => '21 Oct 2022' ],

	'theme' => 'biz-land',
	'folder' => 'content/',
	'styles' => ['styles'],
	'scripts' => ['content'],
	'social' => [
		[ 'type' => 'linkedin', 'link' => 'https://www.linkedin.com/in/rahul-jagtiani-6b856b19/' ],
	],

	'email' => 'bala@iscindia.net',
	'phone' => '+91-44-42646460',
	'address' => 'First Floor,<br />Door no #106, Moore Street<br />Mannadi, Chennai - 600 001.',
	'url' => $local ? 'http://localhost/iscindia/' : '//iscindia.amadeusweb.com/',
	'path' => SITEPATH,
));

render();
?>
