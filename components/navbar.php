<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= base_url('index.php') ?>">KMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('articles/list.php') ?>">Articles</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('documents/list.php') ?>">Documents</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('lessons/list.php') ?>">Lessons</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('discussions/list.php') ?>">Discussions</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('search.php') ?>">Search</a></li>
          <?php if (has_role('admin') || has_role('manager')): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('categories/list.php') ?>">Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('tags/list.php') ?>">Tags</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('reports/analytics.php') ?>">Analytics</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item"><span class="navbar-text me-3">Hi, <?= e($_SESSION['user']['name']) ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-secondary" href="<?= base_url('logout.php') ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-primary" href="<?= base_url('login.php') ?>">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
