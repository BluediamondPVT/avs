<?= $this->include('frontend/layout/header') ?>

<style>
  /* Blog Grid Styles */
#blogGrid {
    margin-bottom: 3rem;
}

.blog-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.blog-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

/* Image Container */
.blog-image-container {
    height: 260px;
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.blog-image {
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.blog-card:hover .blog-image {
    transform: scale(1.1);
}

.blog-placeholder {
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.blog-placeholder i {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.6);
}

/* Hover Overlay */
.blog-overlay {
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(4px);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.blog-card:hover .blog-overlay {
    opacity: 1;
}

.btn-read-more {
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    transform: translateY(20px);
    transition: all 0.4s ease;
    border: none;
    background: #fff;
    color: #333;
}

.blog-card:hover .btn-read-more {
    transform: translateY(0);
}

.btn-read-more:hover {
    background: #f8f9fa;
    color: #000;
}

/* Date Badge */
.date-badge {
    top: 20px;
    right: 20px;
    z-index: 10;
}

.badge-content {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 10px 14px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    min-width: 60px;
}

.badge-content .day {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: #333;
    line-height: 1.2;
}

.badge-content .month {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: #667eea;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Blog Content */
.blog-content {
    padding: 1.8rem;
}

.blog-title {
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.4;
    margin-bottom: 1rem;
}

.blog-title a {
    color: #1a1a1a;
    transition: color 0.3s ease;
    background: linear-gradient(to right, #667eea, #764ba2);
    background-size: 0 2px;
    background-repeat: no-repeat;
    background-position: left bottom;
    transition: background-size 0.3s ease, color 0.3s ease;
}

.blog-title a:hover {
    color: #667eea;
    background-size: 100% 2px;
}

.blog-excerpt {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

/* Blog Footer */
.blog-footer {
    padding-top: 1.2rem;
    border-top: 1px solid #e9ecef;
}

.blog-meta {
    font-size: 0.85rem;
    color: #999;
    display: flex;
    align-items: center;
    gap: 6px;
}

.blog-meta i {
    font-size: 1rem;
    color: #667eea;
}

.read-more-link {
    font-size: 0.9rem;
    font-weight: 600;
    color: #F26522;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.3s ease;
}

.read-more-link:hover {
    gap: 10px;
    color: #c95119ff;
}

/* Empty State */
.empty-state {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    border-radius: 20px;
    padding: 4rem 2rem !important;
}

.empty-icon i {
    font-size: 5rem;
    color: #667eea;
    opacity: 0.6;
}

.empty-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 0.5rem;
}

.empty-text {
    color: #666;
    font-size: 1.1rem;
}

/* Pagination Styling */
.custom-pagination {
    display: flex;
    justify-content: center;
}

/* Responsive */
@media (max-width: 768px) {
    .blog-image-container {
        height: 220px;
    }
    
    .blog-title {
        font-size: 1.1rem;
    }
    
    .blog-content {
        padding: 1.5rem;
    }
}

</style>


<main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-start">
            <div class="col-lg-8">
              <h1 class="heading-title">Knowledge Hub</h1>
             
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="current">Knowledge Hub</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Blog Section -->
    <section class="container-fluid py-5" id="services">
      <div class="container">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <span class="description-title">Knowledge Hub</span>
          <h2>Latest Articles & Updates</h2>
          
        </div>

        <!-- Blog Grid -->
<div class="row g-4" id="blogGrid">
    <?php if(!empty($blogs) && is_array($blogs)): ?>
        <?php foreach($blogs as $index => $blog): ?>
            <div class="col-lg-4 col-md-6 mb-4 blog-card-wrapper" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="blog-card h-100">
                    <!-- Blog Image Container with Overlay -->
                    <div class="blog-image-container position-relative overflow-hidden">
                        <?php if(!empty($blog['image'])): ?>
                            <img src="<?= base_url('uploads/' . $blog['image']) ?>" 
                                 class="blog-image w-100" 
                                 alt="<?= esc($blog['title']) ?>">
                        <?php else: ?>
                            <div class="blog-image blog-placeholder d-flex align-items-center justify-content-center">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Hover Overlay -->
                      
                        
                        <!-- Date Badge -->
                        <div class="date-badge position-absolute">
                            <div class="badge-content">
                                <span class="day"><?= date('d', strtotime($blog['created_at'])) ?></span>
                                <span class="month"><?= date('M', strtotime($blog['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Blog Content -->
                    <div class="blog-content">
                        <h5 class="blog-title mb-3">
                            <a href="<?= base_url('blog/' . $blog['id']) ?>" class="text-decoration-none">
                                <?= esc($blog['title']) ?>
                            </a>
                        </h5>
                        
                        <p class="blog-excerpt">
                            <?= esc(substr($blog['description'], 0, 130)) ?>...
                        </p>
                        
                        <!-- Blog Footer -->
                        <div class="blog-footer d-flex align-items-center justify-content-between">
                            <div class="blog-meta">
                                <i class="bi bi-calendar3"></i> 
                                <span><?= date('M d, Y', strtotime($blog['created_at'])) ?></span>
                            </div>
                            <a href="<?= base_url('blog/' . $blog['id']) ?>" class="read-more-link">
                                Read More <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="empty-state text-center py-5">
                <div class="empty-icon mb-4">
                    <i class="bi bi-journal-text"></i>
                </div>
                <h3 class="empty-title">No Articles Available Yet</h3>
                <p class="empty-text">Check back soon for the latest updates and insights!</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if(!empty($blogs) && isset($pager)): ?>
    <div class="row mt-5">
        <div class="col-12">
            <nav aria-label="Blog pagination" class="custom-pagination">
                <?= $pager->links() ?>
            </nav>
        </div>
    </div>
<?php endif; ?>


      </div>
    </section>

</main>



<?= $this->include('frontend/layout/footer') ?>
