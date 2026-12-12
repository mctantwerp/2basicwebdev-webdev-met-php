<?php
require_once 'functions.php';

$title = 'Line-up';
$page = 'lineup';

require 'partials/header.php';
?>

  <main class="container">
    <section class="page-title">
      <h1>Line-up</h1>
      <p>Twaalf acts over drie dagen. De uren kunnen nog schuiven, kijk de week zelf nog eens.</p>
    </section>

    <section class="lineup__day">
      <h2>Vrijdag 13 augustus</h2>
      <ul class="lineup__grid">
          <li class="act act--headliner">
            <h3 class="act__name">De Nachtploeg</h3>
            <p class="act__time">23:00 · Main stage</p>
          </li>
          <li class="act">
            <h3 class="act__name">Neon Nonkels</h3>
            <p class="act__time">21:30 · Main stage</p>
          </li>
          <li class="act">
            <h3 class="act__name">Mira Mondo</h3>
            <p class="act__time">20:00 · De Tent</p>
          </li>
          <li class="act">
            <h3 class="act__name">Echo Echo</h3>
            <p class="act__time">18:30 · De Tent</p>
          </li>
      </ul>
    </section>

    <section class="lineup__day">
      <h2>Zaterdag 14 augustus</h2>
      <ul class="lineup__grid">
          <li class="act act--headliner">
            <h3 class="act__name">Lila Storm</h3>
            <p class="act__time">22:45 · Main stage</p>
          </li>
          <li class="act">
            <h3 class="act__name">De Kuststrook</h3>
            <p class="act__time">21:00 · Main stage</p>
          </li>
          <li class="act">
            <h3 class="act__name">Trio Tram 7</h3>
            <p class="act__time">19:30 · De Tent</p>
          </li>
          <li class="act">
            <h3 class="act__name">Zuiderzon</h3>
            <p class="act__time">17:00 · De Wei</p>
          </li>
      </ul>
    </section>

    <section class="lineup__day">
      <h2>Zondag 15 augustus</h2>
      <ul class="lineup__grid">
          <li class="act act--headliner">
            <h3 class="act__name">Kapitein Koraal</h3>
            <p class="act__time">22:00 · Main stage</p>
          </li>
          <li class="act">
            <h3 class="act__name">Stormvogel</h3>
            <p class="act__time">20:15 · Main stage</p>
          </li>
          <li class="act">
            <h3 class="act__name">Fanfare Fien</h3>
            <p class="act__time">18:00 · De Wei</p>
          </li>
          <li class="act">
            <h3 class="act__name">Bas & de Bassisten</h3>
            <p class="act__time">16:30 · De Tent</p>
          </li>
      </ul>
    </section>
  </main>

<?php require 'partials/footer.php'; ?>
