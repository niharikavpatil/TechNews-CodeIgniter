<?php
namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    public function index()
    {
        $articleModel = new ArticleModel();
        $categoryModel = new CategoryModel();

        $featuredArticle = $articleModel->getFeaturedArticle();
        $featuredId = $featuredArticle['id'] ?? null;

        $recommendedArticles = $articleModel->getRecommendations($featuredId);

        $excludedIds = [];

        if ($featuredId !== null) {
            $excludedIds[] = $featuredId;
        }

        foreach ($recommendedArticles as $article) {
            $excludedIds[] = $article['id'];
        }

        $moreArticles = $articleModel->getMoreNews($excludedIds);
        $allCategories = $categoryModel->getAllCategories();

        return view('home', [
            'featuredArticle' => $featuredArticle,
            'recommendedArticles' => $recommendedArticles,
            'moreArticles' => $moreArticles,
            'allCategories' => $allCategories
        ]);
    }
}
