<?php
variables([
	'flatten-content-menu' => true, //TODO: DO!
	'social' => [
		[ 'type' => 'linkedin', 'url' => 'https://www.linkedin.com/in/rahul-jagtiani-6b856b19/', 'name' => 'Rahul LinkedIn' ],
	],
]);

add3pScript('https://code.jquery.com/jquery-3.7.1.slim.min.js');
add3pScript('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js');
addStyle('styles');
addScript('content');

function before_file() {
	echo '<hr class="above-header-content" />' . NEWLINE;
	echo '<div id="content" class="container">';
}

function after_file() {
	echo '</div>' . NEWLINES2;
}
