
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">

    <?php if (!empty($featuredArticle)): ?>
        <section class="mb-5">
            <h2 class="section-title mb-3">Featured Headline</h2>

            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-6">
                        <img
                            src="<?= esc(base_url($featuredArticle['image'] ?: 'assets/images/default-article.svg')) ?>"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; min-height: 300px;"
                            alt="<?= esc($featuredArticle['title']) ?>"
                        >
                    </div>

                    <div class="col-md-6 p-4 p-lg-5">
                        <span class="badge bg-primary mb-3">
                            <?= esc($featuredArticle['category_name']) ?>
                        </span>

                        <h1 class="fw-bold mb-3">
                            <?= esc($featuredArticle['title']) ?>
                        </h1>

                        <p class="text-muted">
                            <?= esc($featuredArticle['summary'] ?? '') ?>
                        </p>

                        <p class="small text-muted">
                            By <?= esc($featuredArticle['author_name'] ?? 'TechNews Team') ?>
                        </p>

                        <a href="#" class="btn btn-primary">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>


    <?php if (!empty($recommendedArticles)): ?>
        <section class="mb-5">
            <h2 class="section-title mb-3">Recommended News</h2>

            <div class="row g-4">
                <?php foreach ($recommendedArticles as $article): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img
                                src="<?= esc(base_url($article['image'] ?: 'assets/images/default-article.svg')) ?>"
                                class="card-img-top"
                                style="height: 200px; object-fit: cover;"
                                alt="<?= esc($article['title']) ?>"
                            >

                            <div class="card-body">
                                <span class="small text-primary">
                                    <?= esc($article['category_name']) ?>
                                </span>

                                <h5 class="card-title fw-bold mt-2">
                                    <?= esc($article['title']) ?>
                                </h5>

                                <p class="card-text text-muted">
                                    <?= esc($article['summary'] ?? '') ?>
                                </p>

                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>


    <?php if (!empty($moreArticles)): ?>
        <section class="mb-5">
            <h2 class="section-title mb-3">More News</h2>

            <div class="row g-4">
                <?php foreach ($moreArticles as $article): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img
                                src="<?= esc(base_url($article['image'] ?: 'assets/images/default-article.svg')) ?>"
                                class="card-img-top"
                                style="height: 200px; object-fit: cover;"
                                alt="<?= esc($article['title']) ?>"
                            >

                            <div class="card-body">
                                <span class="small text-primary">
                                    <?= esc($article['category_name']) ?>
                                </span>

                                <h5 class="card-title fw-bold mt-2">
                                    <?= esc($article['title']) ?>
                                </h5>

                                <p class="card-text text-muted">
                                    <?= esc($article['summary'] ?? '') ?>
                                </p>

                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>


    <section class="mb-5">
        <h2 class="section-title mb-3">Browse Categories</h2>

        <div class="row g-3">
            <?php foreach (($allCategories ?? []) as $category): ?>
                <div class="col-6 col-md-4">
                    <div class="card p-3 h-100 shadow-sm border-0">
                        <h5 class="mb-0"><?= esc($category['name']) ?></h5>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>


    <section class="text-center py-4 mb-4">
        <h2 class="fw-bold">About TechNews</h2>

        <p class="text-muted">
            TechNews provides the latest updates about technology,
            artificial intelligence, smartphones, and science.
        </p>

        <p>
            Contact Us:
            <a href="mailto:technews@example.com">
                technews@example.com
            </a>
        </p>
    </section>

</div>

<?= $this->endSection() ?>
