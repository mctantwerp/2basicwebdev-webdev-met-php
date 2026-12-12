<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nieuws · Zomerfestival</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <a href="index.php" class="logo">Zomer<span>festival</span></a>
    <nav class="nav">
      <a href="index.php">Home</a>
      <a href="lineup.php">Line-up</a>
      <a href="tickets.php">Tickets</a>
      <a href="info.php">Info</a>
      <a href="nieuws.php" class="current">Nieuws</a>
      <a href="contact.php">Contact</a>
    </nav>
  </header>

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

  <footer class="site-footer">
    <section class="newsletter">
      <div class="container">
        <h2>Mis geen enkele act</h2>
        <p>Eén mail per maand, met de nieuwe namen zodra ze bekend zijn.</p>
        <form class="newsletter__form" action="#" method="post">
          <label for="newsletter-email" class="visually-hidden">Je e-mailadres</label>
          <input type="email" id="newsletter-email" name="email" placeholder="jij@voorbeeld.be" required>
          <button type="submit" class="button button--light">Inschrijven</button>
        </form>
      </div>
    </section>
    <div class="container site-footer__bottom">
      <p>Zomerfestival · 13 tot 15 augustus 2027 · Antwerpen</p>
      <nav class="site-footer__links">
        <a href="info.php">Info</a>
        <a href="contact.php">Contact</a>
        <a href="https://www.instagram.com/">Instagram</a>
      </nav>
    </div>
  </footer>
</body>
</html>
