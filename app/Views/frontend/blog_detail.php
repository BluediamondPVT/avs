<?= $this->include('frontend/layout/header') ?>

<style>
/* Blog Detail Page Styles */
.blog-detail-content-section {
    padding: 60px 0;
}

.blog-detail-wrapper {
    max-width: 900px;
    margin: 0 auto;
}

.blog-meta-info {
    display: flex;
    align-items: center;
    gap: 2rem;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #e9ecef;
}

.blog-meta-info .meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #666;
    font-size: 0.95rem;
}

.blog-meta-info .meta-item i {
    color: #667eea;
    font-size: 1.1rem;
}

.blog-featured-image {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    margin-bottom: 3rem;
}

.blog-detail-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
    margin-bottom: 3rem;
}

.blog-detail-content p {
    margin-bottom: 1.5rem;
}

.back-to-blogs {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.back-to-blogs:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    color: white;
    gap: 15px;
}

.share-article {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 15px;
    margin-top: 3rem;
}

.share-article h5 {
    margin-bottom: 1rem;
    color: #333;
}

.share-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.share-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.share-btn:hover {
    transform: translateY(-2px);
}

.share-btn.facebook {
    background: #1877f2;
    color: white;
}

.share-btn.twitter {
    background: #1da1f2;
    color: white;
}

.share-btn.linkedin {
    background: #0a66c2;
    color: white;
}

.share-btn.whatsapp {
    background: #25d366;
    color: white;
}

@media (max-width: 768px) {
    .blog-meta-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .blog-detail-content {
        font-size: 1rem;
    }
}

.justify {
    text-align:justify;
}
</style>

<main class="main">

    <!-- Page Title with Breadcrumbs -->
    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-start">
            <div class="col-lg-10">
              <h1 class="heading-title"><?= esc($blog['title']) ?></h1>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="<?= base_url('/') ?>">Home</a></li>
            <li><a href="<?= base_url('knowledge-hub') ?>">Knowledge Hub</a></li>
            <li class="current"><?= esc(strlen($blog['title']) > 50 ? substr($blog['title'], 0, 50) . '...' : $blog['title']) ?></li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Blog Content Section -->
    <section class="blog-detail-content-section">
        <div class="container">
            <div class="blog-detail-wrapper">
                
                <!-- Blog Meta Information -->
                <div class="blog-meta-info" data-aos="fade-up">
                    <div class="meta-item">
                        <i class="bi bi-calendar3"></i>
                        <span>Published: <?= date('F d, Y', strtotime($blog['created_at'])) ?></span>
                    </div>
                    <?php if(!empty($blog['updated_at']) && $blog['updated_at'] != $blog['created_at']): ?>
                        <div class="meta-item">
                            <i class="bi bi-clock-history"></i>
                            <span>Updated: <?= date('M d, Y', strtotime($blog['updated_at'])) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Featured Image -->
                <?php if(!empty($blog['image'])): ?>
                    <img src="<?= base_url('uploads/' . $blog['image']) ?>" 
                         class="blog-featured-image" 
                         alt="<?= esc($blog['title']) ?>"
                         data-aos="zoom-in">
                <?php endif; ?>

                <!-- Blog Content -->
                <article class="blog-detail-content justify" data-aos="fade-up">
                    <?= nl2br(esc($blog['description'])) ?>
                </article>

                <!-- Share Article Section -->
                <div class="share-article" data-aos="fade-up">
                    <h5><i class="bi bi-share"></i> Share this article</h5>
                    <div class="share-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" 
                           target="_blank" 
                           class="share-btn facebook">
                            <i class="bi bi-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>&text=<?= urlencode($blog['title']) ?>" 
                           target="_blank" 
                           class="share-btn twitter">
                            <i class="bi bi-twitter-x"></i> Twitter
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(current_url()) ?>" 
                           target="_blank" 
                           class="share-btn linkedin">
                            <i class="bi bi-linkedin"></i> LinkedIn
                        </a>
                        <a href="https://api.whatsapp.com/send?text=<?= urlencode($blog['title'] . ' - ' . current_url()) ?>" 
                           target="_blank" 
                           class="share-btn whatsapp">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="text-center mt-5" data-aos="fade-up">
                    <a href="<?= base_url('knowledge-hub') ?>" class="back-to-blogs">
                        <i class="bi bi-arrow-left"></i>
                        Back to Knowledge Hub
                    </a>
                </div>

            </div>
        </div>
    </section>

</main>

<?= $this->include('frontend/layout/footer') ?>
