<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact · Zomerfestival</title>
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
      <a href="nieuws.php">Nieuws</a>
      <a href="contact.php" class="current">Contact</a>
    </nav>
  </header>

  <main class="container">
    <section class="page-title">
      <h1>Contact</h1>
      <p>Een vraag over je ticket, als artiest of als pers? We antwoorden binnen twee werkdagen.</p>
    </section>

    <form class="form" action="#" method="post">
      <label>
        Naam
        <input type="text" name="name" required>
      </label>
      <label>
        E-mail
        <input type="email" name="email" required>
      </label>
      <label>
        Onderwerp
        <select name="subject">
          <option value="tickets">Tickets</option>
          <option value="artiesten">Artiesten</option>
          <option value="pers">Pers</option>
          <option value="andere">Iets anders</option>
        </select>
      </label>
      <label>
        Bericht
        <textarea name="message" required></textarea>
      </label>
      <button type="submit" class="button">Versturen</button>
    </form>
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
