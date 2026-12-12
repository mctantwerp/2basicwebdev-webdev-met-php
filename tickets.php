<?php
require_once 'functions.php';

$title = 'Tickets';
$page = 'tickets';
$footerClass = 'site-footer--compact';

require 'partials/header.php';
?>

  <main class="container">
    <section class="page-title">
      <h1>Tickets</h1>
      <p>Je ticket is persoonlijk. Neem je identiteitskaart mee naar de ingang.</p>
    </section>

    <section class="cards">
      <article class="card">
        <h2>Dagticket</h2>
        <span class="price">€ 69</span>
        <p>Eén dag naar keuze, van 14:00 tot 02:00.</p>
        <a href="contact.php" class="button">Bestellen</a>
      </article>
      <article class="card card--featured">
        <h2>Combiticket</h2>
        <span class="price">€ 159</span>
        <p>Alle drie de dagen. Het populairste ticket.</p>
        <a href="contact.php" class="button button--light">Bestellen</a>
      </article>
      <article class="card">
        <h2>Camping</h2>
        <span class="price">€ 35</span>
        <p>Enkel samen met een combiticket. Open van donderdag tot maandag.</p>
        <a href="contact.php" class="button">Bestellen</a>
      </article>
    </section>
  </main>

<?php require 'partials/footer.php'; ?>
