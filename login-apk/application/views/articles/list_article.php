<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>List of Article</title>

	<?php $this->load->view('partials/head'); ?> <!-- hanya sekali -->
</head>

<body>
	<?php $this->load->view('partials/navbar'); ?> <!-- tambahkan ini -->

	<h1>List Artikel</h1>

	<ul>
		<?php foreach ($articles as $article): ?>
			<li>
				<a href="<?= site_url('article/'.$article->slug) ?>">
					<?= $article->title ? html_escape($article->title) : "No Title" ?>
				</a>
			</li>
		<?php endforeach ?>
	</ul>
	<?php $this->load->view('partials/footer'); ?>
</body>

</html>