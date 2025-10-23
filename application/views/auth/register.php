<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create account · CI3 Blog</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body{background:#f7f7fb;}
    .auth-card{max-width:520px;margin:7vh auto;padding:2rem;background:#fff;border-radius:.5rem;
               box-shadow:0 10px 25px rgba(0,0,0,.07);}
    .brand{font-weight:700;letter-spacing:.3px}
  </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
  <a class="navbar-brand brand" href="<?= site_url('dashboard') ?>">CI3 Blog</a>
</nav>

<div class="auth-card">
  <h4 class="mb-3">Create your account</h4>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
  <?php endif; ?>
  <?php if(validation_errors()): ?>
    <div class="alert alert-warning mb-3"><?= validation_errors(); ?></div>
  <?php endif; ?>

  <form method="post" action="<?= site_url('auth/register') ?>">
    <div class="form-row">
      <div class="form-group col-sm-6">
        <label>First name</label>
        <input type="text" name="name" class="form-control" required
               value="<?= set_value('name'); ?>">
      </div>
      <div class="form-group col-sm-6">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required
               value="<?= set_value('email'); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-sm-6">
        <label>Password</label>
        <input type="password" name="password" class="form-control" minlength="6" required>
      </div>
      <div class="form-group col-sm-6">
        <label>Confirm password</label>
        <input type="password" name="password_confirm" class="form-control" minlength="6" required>
      </div>
    </div>

    <button class="btn btn-primary btn-block" type="submit">Create account</button>
  </form>

  <p class="text-center mt-3 mb-0">
    Already have an account? <a href="<?= site_url('auth/login') ?>">Sign in</a>
  </p>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
