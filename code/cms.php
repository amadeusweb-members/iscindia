<?php
include_once 'functions.php';

am_var('live', endsWith(__DIR__,'-live')); // TODO: || !endsWith(__DIR__,'_qa')
am_var('local', $local = $_SERVER['HTTP_HOST'] ==='localhost');

bootstrap(array(
	'name' => 'Interlink Shipping and Clearing Pvt. Ltd.',
	'safeName' => 'iscindia',
	'byline' => 'Synonymous with Quality and Speed',
	'contact_mobile' => 'tel:+91-444246460',
	'contact_email' => 'mailto:bala@iscindia.net?subject=enquiry+regarding+shipping',

	'version' => [ 'id' => '3.1', 'date' => '30 Oct 2024' ],

	'theme' => 'biz-land',
	'folder' => 'content/',
	'og:image' => '%url%logo-iscindia.png?fver=1',
	'image-in-logo' => '-name-only.png?fver=2',

	'styles' => ['styles'],
	'scripts' => ['content'],
	'social' => [
		[ 'type' => 'linkedin', 'link' => 'https://www.linkedin.com/in/rahul-jagtiani-6b856b19/' ],
	],

	'email' => 'bala@iscindia.net',
	'phone' => '+91-44-42646460',
	'address' => 'First Floor,<br />Door no #106, Moore Street<br />Mannadi, Chennai - 600 001.',
	'url' => $local ? 'http://localhost/businesses/iscindia/' : 'https://iscindia.net/',
	'path' => SITEPATH,
	'no-local-stats' => true,
));

render();
?>
