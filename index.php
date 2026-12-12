<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home · Zomerfestival</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header site-header--overlay">
    <a href="index.php" class="logo">Zomer<span>festival</span></a>
    <nav class="nav">
      <a href="index.php" class="current">Home</a>
      <a href="lineup.php">Line-up</a>
      <a href="tickets.php">Tickets</a>
      <a href="info.php">Info</a>
      <a href="nieuws.php">Nieuws</a>
      <a href="contact.php">Contact</a>
    </nav>
  </header>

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
