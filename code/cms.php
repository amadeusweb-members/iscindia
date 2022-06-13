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

	'version' => [ 'id' => '1', 'date' => '13 Jun 2022' ],

	'start_year' => '1909',
	'theme' => 'cv-modern-blog',
	'folder' => 'content/',
	'styles' => ['styles'],

	'url' => am_var('live') ? ($local ? 'http://localhost/iscindia-live/' : '//iscindia.net/')
		: ($local ? 'http://localhost/iscindia/' : '//qa2.iscindia.net/'),
	'path' => SITEPATH,
));

render();
?>
