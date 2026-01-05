<?php
variables([
	'flatten-content-menu' => true, //TODO: DO!
	'social' => [
		[ 'type' => 'linkedin', 'url' => 'https://www.linkedin.com/in/rahul-jagtiani-6b856b19/', 'name' => 'Rahul LinkedIn' ],
	],
]);

addStyle('styles');

function before_file() {
	echo '<div id="content" class="container pt-4">';
	echo '<div class="text-center p-2">' . getSnippet('contact-inline') . '</div><hr class="w-75 m-auto" />';
}

function after_file() {
	echo '</div>' . NEWLINES2;
}

function enrichThemeVars($vars, $what) {
	if ($what == 'header') {
		if (nodeIs(SITEHOME))
			$vars['optional-slider'] = returnLines(SITEPATH . '/data/snippets/parallax-slider.html');
	}

	return $vars;
}
