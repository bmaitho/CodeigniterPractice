<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard · CI3 Blog</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body{background:#f5f6fa;}
    .card-link{display:flex;align-items:center;justify-content:space-between}
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <a class="navbar-brand font-weight-bold" href="<?= site_url('dashboard') ?>">CI3 Blog</a>

  <div class="ml-auto d-flex align-items-center">
    <span class="mr-3 text-muted small">
      <?= 'Signed in as <strong>'.html_escape($this->session->userdata('name')).'</strong>' ?>
    </span>
    <a class="btn btn-outline-secondary btn-sm mr-2" href="<?= site_url('categories') ?>">Categories</a>
    <a class="btn btn-outline-secondary btn-sm mr-3" href="<?= site_url('posts') ?>">Posts</a>
    <a class="btn btn-danger btn-sm" href="<?= site_url('auth/logout') ?>">Logout</a>
  </div>
</nav>

<div class="container my-5">
  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
  <?php endif; ?>

  <div class="row">
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Manage Categories</h5>
          <p class="card-text text-muted mb-4">
            Create and organize categories for your posts.
          </p>
          <a class="btn btn-primary" href="<?= site_url('categories') ?>">Open Categories</a>
        </div>
      </div>
    </div>

    <div class="col-md-6 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Manage Posts</h5>
          <p class="card-text text-muted mb-4">
            Add new posts, upload images, edit or delete existing entries.
          </p>
          <a class="btn btn-primary" href="<?= site_url('posts') ?>">Open Posts</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-muted small">
    <em>Tip:</em> use the top-right buttons to jump straight into Categories or Posts any time.
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
