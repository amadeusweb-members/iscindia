<?php
function before_file() {
	if (am_var('embed')) return;

	echo '<hr class="above-header-content" />' . am_var('nl');

	echo '<div id="content" class="container">';
}

function after_file() {
	if (am_var('embed')) return;
	echo '</div>';
}

function item_r($col, $item, $return = false) {
	$cols = am_var('sectionColumns');

	$r = $item[$cols[$col]];

	$r = str_replace('|', '<br />', $r);
	$r = simplify_encoding($r);
	$r = replace_vars($r);
	if ($return) return $r;

	echo $r;
}

?>
