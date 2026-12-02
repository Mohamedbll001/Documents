
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="assest/img/favicon.png" />
    <title>Portfolio - <?= e($profile['name']) ?></title>
</head>
<body>
  <!-- header -->
<header class="navbar">
  <div class="container">
     <a href="index.html" class="logo">
        <img src="assest/img/logo.png" alt="GOSLINE logo" class="logo-img" />
        <b>GOS<span>LINE</span></b>
    </a>
    <button class="menu-toggle" id="menuToggle" aria-label="Open menu">☰</button>
    <div class="nav-menu" id="navMenu">
      <nav class="nav-links">
        <a href="#features">Features</a>
        <a href="#how">How it works</a>
        <a href="#faq">FAQ</a>
      </nav>
      <div class="nav-actions" id="navActions">
        <a href="#" class="btn btn-outline">Login</a>
        <a href="#" class="btn btn-primary">Create Account</a>
      </div>
    </div>
  </div>
</header>

<main>
  <section class="hero">
    <div class="container hero-grid">

      <div class="hero-text">
        <span class="badge glass fade-up"><?= e($profile['badge']) ?></span>
        <h1 class="fade-up delay-1">
          xkon ?
          <span class="gradient-text"><?= e($profile['name']) ?></span>
        </h1>
      </div>

      <div class="hero-visual fade-up delay-3">
        <div class="phone-glass">
          <div class="phone-avatar">
            <img src="<?= e($profile['avatar']) ?>" alt="me">
          </div>
          <h3><?= e($profile['username']) ?></h3>
          <p><?= e($profile['role']) ?></p>

          <!-- liens sociaux dynamiques -->
          <?php foreach ($socials as $social): ?>
            <a href="<?= e($social['url']) ?>" class="phone-link">
              <?= e($social['label']) ?>
              <img src="<?= e($social['icon']) ?>" alt="<?= e($social['label']) ?>">
            </a>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </section>

  <section class="features" id="features">
    <div class="container">
      <h2 class="section-title reveal">projects</h2>
      <div class="features-grid">

        <?php foreach ($projects as $project): ?>
          <article class="feature-card glass reveal">

            <?php if (!empty($project['link'])): ?>
              <!-- projet disponible : icône cliquable -->
              <a href="<?= e($project['link']) ?>" class="feature-icon">
                <img src="<?= e($project['icon']) ?>" alt="<?= e($project['title']) ?>">
              </a>
            <?php else: ?>
              <!-- projet pas encore prêt : icône sans lien -->
              <span class="feature-icon">
                <img src="<?= e($project['icon']) ?>" alt="<?= e($project['title']) ?>">
              </span>
            <?php endif; ?>

            <h3><?= e($project['title']) ?></h3>
            <p><?= e($project['description']) ?></p>

            <?php if (empty($project['link'])): ?>
              <p><em>Coming soon...</em></p>
            <?php endif; ?>

          </article>
        <?php endforeach; ?>

      </div>
    </div>
  </section>
</main>

<footer>
  <div class="container footer-grid">
    <a href="index.php" class="logo">
      <img src="assest/img/logo.png" alt="" class="logo-img" />
      <b>GOS<span>LINE</span></b>
    </a>
  </div>
  <p class="copyright">© gobline — Built with PHP, HTML &amp; CSS</p>
</footer>

</body>
</html>