<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · Zomerfestival</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header <?= $headerClass ?? '' ?>">
    <a href="index.php" class="logo">Zomer<span>festival</span></a>
    <nav class="nav">
      <a href="index.php" class="<?= $page === 'home' ? 'current' : '' ?>">Home</a>
      <a href="lineup.php" class="<?= $page === 'lineup' ? 'current' : '' ?>">Line-up</a>
      <a href="tickets.php" class="<?= $page === 'tickets' ? 'current' : '' ?>">Tickets</a>
      <a href="info.php" class="<?= $page === 'info' ? 'current' : '' ?>">Info</a>
      <a href="nieuws.php" class="<?= $page === 'nieuws' ? 'current' : '' ?>">Nieuws</a>
      <a href="contact.php" class="<?= $page === 'contact' ? 'current' : '' ?>">Contact</a>
    </nav>
  </header>
