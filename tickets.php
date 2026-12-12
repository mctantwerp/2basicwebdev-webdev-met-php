<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tickets · Zomerfestival</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <a href="index.php" class="logo">Zomer<span>festival</span></a>
    <nav class="nav">
      <a href="index.php">Home</a>
      <a href="lineup.php">Line-up</a>
      <a href="tickets.php" class="current">Tickets</a>
      <a href="info.php">Info</a>
      <a href="nieuws.php">Nieuws</a>
      <a href="contact.php">Contact</a>
    </nav>
  </header>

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

  <footer class="site-footer site-footer--compact">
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
