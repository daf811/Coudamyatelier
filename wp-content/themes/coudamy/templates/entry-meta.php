<?php
	$categories = get_the_category();

	$cat = false;
	if($categories) {
		$cat = $categories[0]->name;
	}
?>

<div class="infos">
	<?= $cat; ?>
	<?php
	$posttags = get_the_tags();
	if ($posttags) {
		foreach($posttags as $tag) {
			echo $tag->name . ' ';
		}
	} ?>
</div>
