<?php

class Article extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('article/Article_model', 'article_model'); // pakai alias
	}

	public function index()
	{
		$data['articles'] = $this->article_model->get();

		if (count($data['articles']) > 0) {
			$this->load->view('articles/list_article.php', $data);
		} else {
			$this->load->view('articles/empty_article.php');
		}
	}

	public function show($slug = null)
	{
		if (!$slug) {
			redirect('article/article');
			return; // Hentikan eksekusi
		}

		$data['articles'] = $this->article_model->find_by_slug($slug);

		if (!$data['articles']) {
			$this->load->view('articles/empty_article.php');
			return;
		}

		$this->load->view('articles/show_article.php', $data);
	}
}
