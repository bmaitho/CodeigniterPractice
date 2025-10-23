<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login · CI3 Blog</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body{background:#f7f7fb;}
    .auth-card{max-width:420px;margin:7vh auto;padding:2rem;background:#fff;border-radius:.5rem;
               box-shadow:0 10px 25px rgba(0,0,0,.07);}
    .brand{font-weight:700;letter-spacing:.3px}
  </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
  <a class="navbar-brand brand" href="<?= site_url('dashboard') ?>">CI3 Blog</a>
  <span class="navbar-text small">Welcome back</span>
</nav>

<div class="auth-card">
  <h4 class="mb-3">Sign in</h4>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
  <?php endif; ?>
  <?php if(validation_errors()): ?>
    <div class="alert alert-warning mb-3"><?= validation_errors(); ?></div>
  <?php endif; ?>

  <form method="post" action="<?= site_url('auth/login') ?>">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required
             value="<?= set_value('email'); ?>">
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Login</button>
  </form>

  <p class="text-center mt-3 mb-0">
    <a href="<?= site_url('auth/register') ?>">Create an account</a>
  </p>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
