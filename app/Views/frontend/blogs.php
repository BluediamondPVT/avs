<?= $this->include('frontend/layout/header') ?>

<div class="container my-5">
    <h1 class="mb-4">Our Blog</h1>
    
    <div class="row">
        <?php if(!empty($blogs)): ?>
            <?php foreach($blogs as $blog): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if($blog['image']): ?>
                            <img src="<?= base_url('uploads/' . $blog['image']) ?>" class="card-img-top" alt="<?= esc($blog['title']) ?>" style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= esc($blog['title']) ?></h5>
                            <p class="card-text flex-grow-1"><?= esc(substr($blog['description'], 0, 150)) ?>...</p>
                            <div>
                                <small class="text-muted">Posted: <?= date('M d, Y', strtotime($blog['created_at'])) ?></small>
                                <a href="<?= base_url('blog/' . $blog['id']) ?>" class="btn btn-primary btn-sm mt-2 d-block">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">No blog posts available yet.</div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if(isset($pager)): ?>
        <div class="mt-4">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->include('frontend/layout/footer') ?>
