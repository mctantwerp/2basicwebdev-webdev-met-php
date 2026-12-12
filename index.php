<?php
require_once 'functions.php';

$title = 'Home';
$page = 'home';
$headerClass = 'site-header--overlay';

require 'partials/header.php';
?>

  <main>
    <section class="hero">
      <div>
        <h1>Zomerfestival</h1>
        <p class="hero__date">13, 14 en 15 augustus 2027 · Antwerpen</p>
        <a href="tickets.php" class="button">Koop je tickets</a>
      </div>
    </section>

    <section class="section section--dark">
      <div class="container">
        <h2>Drie dagen, drie podia</h2>
        <div class="highlights">
          <article class="highlight">
            <h3>De Nachtploeg</h3>
            <p>Vrijdag, afsluiter op de main stage</p>
          </article>
          <article class="highlight">
            <h3>Lila Storm</h3>
            <p>Zaterdag, voor het eerst in België</p>
          </article>
          <article class="highlight">
            <h3>Kapitein Koraal</h3>
            <p>Zondag, met de volledige band</p>
          </article>
        </div>
        <a href="lineup.php" class="button button--light">Bekijk de line-up</a>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <h2>Laatste nieuws</h2>
        <div class="cards">
          <article class="card">
            <span class="card__date">2 december</span>
            <h3>De eerste namen zijn binnen</h3>
            <p>De Nachtploeg, Lila Storm en Kapitein Koraal openen de affiche.</p>
            <a href="nieuws.php" class="button">Lees meer</a>
          </article>
          <article class="card">
            <span class="card__date">18 november</span>
            <h3>Early bird is uitverkocht</h3>
            <p>Combitickets zijn er nog, aan de gewone prijs.</p>
            <a href="nieuws.php" class="button">Lees meer</a>
          </article>
        </div>
      </div>
    </section>
  </main>

<?php require 'partials/footer.php'; ?>
