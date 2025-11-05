<!DOCTYPE html>
<html lang="en">

<head>

	<!-- <style>
		/* body {
			font-family: Arial, sans-serif;
			margin: 0;
			padding: 0;
			background-color: #f4f4f4;
			color: #333;
		}

		.navbar {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 1rem 2rem;
			background-color: #fff;
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
		} */

		/* .navbar .logo {
			font-size: 1.5rem;
			font-weight: bold;
		}

		.navbar ul {
			list-style: none;
			display: flex;
			gap: 1.5rem;
		}

		.navbar a {
			text-decoration: none;
			color: #333;
			font-weight: bold;
		}

		.container {
			max-width: 960px;
			margin: 2rem auto;
			padding: 0 1rem;
		}

		.hero {
			text-align: center;
			padding: 4rem 0;
			background-color: #e9e9e9;
		}

		.hero h1 {
			font-size: 3rem;
			margin: 0;
		}

		.hero p {
			font-size: 1.2rem;
			color: #666;
		}

		.section {
			padding: 2rem 0;
		}

		.section h2 {
			text-align: center;
			margin-bottom: 2rem;
			font-size: 2rem;
		}

		.project-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
			gap: 1.5rem;
		}

		.project-card {
			background-color: #fff;
			padding: 1.5rem;
			border-radius: 8px;
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
		}

		.project-card h3 {
			margin-top: 0;
			text-align: center;
		}

		.contact-form {
			display: flex;
			flex-direction: column;
			gap: 1rem;
			max-width: 500px;
			margin: 0 auto;
		}

		.contact-form input,
		.contact-form textarea {
			padding: 0.8rem;
			border: 1px solid #ccc;
			border-radius: 4px;
		}

		.contact-form button {
			padding: 0.8rem;
			border: none;
			background-color: #333;
			color: #fff;
			cursor: pointer;
			border-radius: 4px;
		}

		.footer {
			text-align: center;
			padding: 1rem;
			background-color: #333;
			color: #fff;
			margin-top: 2rem;
		}

		.project-card img {
			width: 100%;
			/* Gambar akan memenuhi lebar card */
			height: auto;
			/* Mempertahankan rasio aspek gambar */
			border-radius: 4px;
			/* Opsi: tambahkan sedikit sudut melengkung */
			margin-bottom: 10px;
			/* Jarak antara gambar dan teks */
		} */
	</style> -->
	<?php $this->load->view('partials/head.php'); ?>
</head>

<body>
	<?php $this->load->view('partials/navbar.php'); ?>

	<main class="container">
		<section class="hero">
			<h1>Hello, Welcome Afifah 👋</h1>
			<p>Seorang Graphic Design, yang berfokus pada Estetik dan Colorful.</p>
		</section>

		<section id="about" class="section">
			<h2>About Me</h2>
			<p>Hi, I am Afifah, a fresh graduate with a Bachelor’s degree in Informatics from the University of Muhammadiyah Malang. I am a passionate Data Enthusiast and Graphic Design, with expertise in Data Analyst, Machine Learning, Deep Learning and Computer Vision (CV), particulary in image data analysis. I Have strong skills in Python, TensorFlow, SQL, Excel, pivot table, Looker Studio and Google Sheet, along with experience using Google Colab and VS Code for data exploration. Additionally, in the realm of graphic design, I possess strong skills in using Figma and Canva software to create visual designs that range from social media content to UI mockups. I am someone who enjoys learning new things, is accustomed to working both in teams and independently, and is dedicated to ongoing development in the fields of technology and visual creativity.
			</p>
		</section>

		<hr>

		<section id="projects" class="section">
			<h2>My Overview Project</h2>
			<div class="project-grid">
				<div class="project-card">
					<img src="<?php echo base_url('assets/images/sept-flyer.png'); ?>" alt="Promotion at Black Dentist">
					<h3>Promotion at Black Dentist</h3>
					<p>Klaim Promo Sekarang juga !!!</p>
				</div>
				<div class="project-card">
					<img src="<?php echo base_url('assets/images/poster-hk.png'); ?>" alt="Promotion at HK Dentist">
					<h3>Promotion at HK Dentist</h3>
					<p>Klaim Promo Sekarang juga !!!</p>
				</div>
				<div class="project-card">
					<img src="<?php echo base_url('assets/images/sept-flyer.png'); ?>" alt="Promotion at Black Dentist">
					<h3>Promotion at Black Dentist</h3>
					<p>Klaim Promo Sekarang juga !!!</p>
				</div>
			</div>
		</section>

		<hr>


	</main>

	<?php $this->load->view('partials/footer.php'); ?>
</body>

</html>