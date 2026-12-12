<?php
require_once 'functions.php';

$title = 'Nieuws';
$page = 'nieuws';

require 'partials/header.php';
?>

  <main class="container">
    <section class="page-title">
      <h1>Nieuws</h1>
    </section>

    <section class="cards">
      <article class="card">
        <span class="card__date">2 december</span>
        <h2>De eerste namen zijn binnen</h2>
        <p>De Nachtploeg sluit vrijdag af, Lila Storm speelt zaterdag haar eerste Belgische show en Kapitein Koraal komt met de volledige band.</p>
      </article>
      <article class="card">
        <span class="card__date">18 november</span>
        <h2>Early bird is uitverkocht</h2>
        <p>In minder dan een uur waren alle early bird tickets weg. Combitickets zijn er nog, aan de gewone prijs.</p>
      </article>
      <article class="card">
        <span class="card__date">30 oktober</span>
        <h2>Een derde podium: De Wei</h2>
        <p>Achter de vijver komt een klein podium in het gras, voor akoestische sets en de fanfares.</p>
      </article>
    </section>
  </main>

<?php require 'partials/footer.php'; ?>
