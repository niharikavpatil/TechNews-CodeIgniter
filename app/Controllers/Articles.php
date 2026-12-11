<?php
namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Articles extends BaseController
{
    public function add()
    {
        $categories = (new CategoryModel())->getAllCategories();
        return view('pages/add', ['categories' => $categories]);
    }

    public function create()
    {
        $rules = [
            'title' => 'required|min_length[3]',
            'category_id' => 'required|integer',
            'summary' => 'required',
            'content' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));

        $data = [
            'title' => $title,
            'slug' => trim($slug, '-') . '-' . time(),
            'category_id' => $this->request->getPost('category_id'),
            'summary' => $this->request->getPost('summary'),
            'content' => $this->request->getPost('content'),
            'image' => $this->request->getPost('image') ?: null,
            'is_featured' => 0,
            'is_recommended' => 0,
            'status' => 'published',
            'views' => 0,
            'author_name' => session()->get('username') ?? 'Admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        (new ArticleModel())->insert($data);

        return redirect()->to(base_url('post'))
            ->with('success', 'Article added successfully.');
    }

    public function post()
    {
        $articles = (new ArticleModel())
            ->select('articles.*, categories.name AS category_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->orderBy('articles.created_at', 'DESC')
            ->findAll();

        return view('pages/post', ['articles' => $articles]);
    }

    public function article($id)
    {
        $article = (new ArticleModel())
            ->select('articles.*, categories.name AS category_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->where('articles.id', $id)
            ->first();

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('pages/article', ['article' => $article]);
    }

    public function edit($id)
    {
        $article = (new ArticleModel())->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('pages/edit', [
            'article' => $article,
            'categories' => (new CategoryModel())->getAllCategories()
        ]);
    }

    public function update($id)
    {
        $rules = [
            'title' => 'required|min_length[3]',
            'category_id' => 'required|integer',
            'summary' => 'required',
            'content' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));

        (new ArticleModel())->update($id, [
            'title' => $title,
            'slug' => trim($slug, '-') . '-' . time(),
            'category_id' => $this->request->getPost('category_id'),
            'summary' => $this->request->getPost('summary'),
            'content' => $this->request->getPost('content'),
            'image' => $this->request->getPost('image') ?: null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('post'))
            ->with('success', 'Article updated successfully.');
    }

    public function delete($id)
    {
        (new ArticleModel())->delete($id);

        return redirect()->to(base_url('post'))
            ->with('success', 'Article deleted successfully.');
    }

    public function search()
    {
        $term = $this->request->getGet('q');

        $builder = (new ArticleModel())
            ->select('articles.*, categories.name AS category_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->where('articles.status', 'published');

        if ($term) {
            $builder->groupStart()
                ->like('articles.title', $term)
                ->orLike('articles.summary', $term)
                ->orLike('articles.content', $term)
                ->groupEnd();
        }

        return view('pages/search', [
            'articles' => $builder->findAll(),
            'term' => $term
        ]);
    }
}

