<?php

declare(strict_types=1);

$pageRaw = $_GET['page'] ?? '';
$page = is_string($pageRaw) ? strtolower(trim($pageRaw)) : '';
$page = preg_replace('/[^a-z0-9._\/-]/', '', $page) ?? '';
if ($page === '') {
    $page = 'new-page.html';
}
if (!preg_match('/\.(html|php)$/i', $page)) {
    $page .= '.html';
}

$title = 'CMS Page - ' . $page;
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="shortcut icon" href="assets/images/logo/logo-baru.svg">
    <link href="assets/vendors/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
  </head>
  <body data-cms-page-slug="<?php echo htmlspecialchars($page, ENT_QUOTES, 'UTF-8'); ?>">
    <main id="cms-root" class="container py-5">
      <section class="mb-4">
        <h1 class="h3">Halaman Dinamis CMS</h1>
        <p class="text-muted mb-0">Slug aktif: <?php echo htmlspecialchars($page, ENT_QUOTES, 'UTF-8'); ?></p>
      </section>
      <div id="cms-components"></div>
    </main>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/cms-runtime.js"></script>
  </body>
</html>
