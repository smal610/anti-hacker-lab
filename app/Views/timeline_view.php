<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Facebook | Timeline Security Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: Helvetica, Arial, sans-serif; }
        .fb-navbar { background-color: #1877f2; color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .fb-card { background: white; border: none; border-radius: 8px; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2); }
        .fb-btn { background-color: #1877f2; color: white; font-weight: bold; }
        .fb-btn:hover { background-color: #166fe5; color: white; }
        .fb-header { color: #1c1e21; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar fb-navbar sticky-top mb-4">
    <div class="container container-fluid d-flex justify-content-between">
        <span class="navbar-brand mb-0 h1 text-white fw-boldfs-3">facebook <span class="badge bg-danger fs-6 align-middle ms-2">Security Lab</span></span>
        <span class="text-white">Logged in as: <strong>Admin User</strong></span>
    </div>
</nav>

<div class="container" style="max-width: 680px;">

    <?php if (session()->getFlashdata('status')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('status') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card fb-card p-3 mb-4 bg-light border border-warning">
        <h5 class="text-warning fw-bold">Lab Controller</h5>
        <p class="small text-muted mb-2">Switch forms below to understand how vulnerabilities are bypassed or blocked.</p>
    </div>

    <div class="card fb-card p-4 mb-4">
        <h5 class="fb-header mb-3">Create Post</h5>
        
        <ul class="nav nav-tabs mb-3" id="securityTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active text-danger" id="vuln-tab" data-bs-toggle="tab" data-bs-target="#vuln-form" type="button">Vulnerable Form (No CSRF/No Escape)</button>
            </li>
            <li class="nav-item">
                <button class="nav-link text-success" id="secure-tab" data-bs-toggle="tab" data-bs-target="#secure-form" type="button">Secure Form (With CSRF & Protection)</button>
            </li>
        </ul>

        <div class="tab-content" id="securityTabContent">
            <div class="tab-pane fade show active" id="vuln-form" role="tabpanel">
                <form action="<?= base_url('timeline/submitVulnerable') ?>" method="POST">
                    <input type="text" name="author" class="form-control mb-2" placeholder="Your Name" required>
                    <textarea name="content" class="form-control mb-3" rows="3" placeholder="What's on your mind? (Try entering <script>alert('XSS')</script>)" required></textarea>
                    <button type="submit" class="btn fb-btn w-100">Post (Unprotected)</button>
                </form>
            </div>

            <div class="tab-pane fade" id="secure-form" role="tabpanel">
                <form action="<?= base_url('timeline/submitSecure') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="text" name="author" class="form-control mb-2" placeholder="Your Name" required>
                    <textarea name="content" class="form-control mb-3" rows="3" placeholder="What's on your mind?" required></textarea>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Post Secured</button>
                </form>
            </div>
        </div>
    </div>

    <h5 class="fb-header mb-3">Timeline Feed</h5>
    
    <?php if (!empty($posts) && is_array($posts)): ?>
        <?php foreach ($posts as $post): ?>
            <div class="card fb-card p-4 mb-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle bg-secondary text-white text-center d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; margin-right: 12px;">
                        <?= strtoupper(substr($post['author'], 0, 1)) ?>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-primary"><?= $post['author'] ?></h6>
                        <small class="text-muted"><?= $post['created_at'] ?></small>
                    </div>
                </div>
                <div class="post-content mt-2">
                    <p class="fs-5 text-dark"><?= esc($post['content']) ?></p>
                </div>
                <hr class="text-muted my-2">
                <div class="d-flex justify-content-around text-muted small fw-bold pt-1">
                    <span>👍 Like</span>
                    <span>💬 Comment</span>
                    <span>↩️ Share</span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center p-5 text-muted card fb-card">No posts yet. Be the first to publish!</div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>