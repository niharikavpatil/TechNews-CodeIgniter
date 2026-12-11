<?php
namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'title',
        'slug',
        'category_id',
        'summary',
        'content',
        'image',
        'is_featured',
        'is_recommended',
        'status',
        'views',
        'author_name'
    ];

    public function getPublishedArticles()
    {
        return $this->select('articles.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = articles.category_id')
            ->where('articles.status', 'published')
            ->orderBy('articles.created_at', 'DESC');
    }

    public function getFeaturedArticle()
    {
        $article = $this->getPublishedArticles()
            ->where('articles.is_featured', 1)
            ->first();

        if (!$article) {
            $article = $this->getPublishedArticles()->first();
        }

        return $article;
    }

    public function getRecommendations($featuredId = null)
    {
        $builder = $this->getPublishedArticles()
            ->where('articles.is_recommended', 1);

        if ($featuredId !== null) {
            $builder->where('articles.id !=', $featuredId);
        }

        return $builder->limit(3)->findAll();
    }

    public function getMoreNews($excludedIds = [])
    {
        $builder = $this->getPublishedArticles();

        if (!empty($excludedIds)) {
            $builder->whereNotIn('articles.id', $excludedIds);
        }

        return $builder->limit(6)->findAll();
    }
}
