<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Read Article</title>

	<?php $this->load->view('partials/head.php'); ?>



</head>

<body>
	<?php $this->load->view('partials/navbar'); ?>
	<article class="article">
		<h1 class="post-title"><?= $articles->title ? html_escape($articles->title) : "No Title" ?></h1>
		<div class="post-meta">
			Published at <?= $articles->created_at ?>
		</div>
		<div class="post-body">
			<?= $articles->content ?>
		</div>
	</article>

	<?php $this->load->view('partials/footer'); ?>
</body>

</html>