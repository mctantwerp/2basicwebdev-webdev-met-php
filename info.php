<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Info · Zomerfestival</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <a href="index.php" class="logo">Zomer<span>festival</span></a>
    <nav class="nav">
      <a href="index.php">Home</a>
      <a href="lineup.php">Line-up</a>
      <a href="tickets.php">Tickets</a>
      <a href="info.php" class="current">Info</a>
      <a href="nieuws.php">Nieuws</a>
      <a href="contact.php">Contact</a>
    </nav>
  </header>

  <main class="container">
    <section class="page-title">
      <h1>Info</h1>
      <p>Alles wat je moet weten voor je vertrekt.</p>
    </section>

    <div class="info-grid">
      <section>
        <h2>Bereikbaarheid</h2>
        <p>Het festival ligt op tien minuten fietsen van Antwerpen-Centraal. Er is een gratis fietsparking aan de ingang.</p>
        <p>Met de auto? Parkeer aan P+R Merksem en neem de shuttle. Op het terrein zelf is geen parking.</p>

        <h2>Openingsuren</h2>
        <p>Vrijdag tot zondag van 14:00 tot 02:00. De camping is open van donderdag 12:00 tot maandag 12:00.</p>
      </section>

      <section class="faq">
        <h2>Vaak gevraagd</h2>
        <details>
          <summary>Mag ik eten en drinken meenemen?</summary>
          <p>Een lege drinkbus mag mee. Aan de waterpunten vul je hem gratis.</p>
        </details>
        <details>
          <summary>Hoe betaal ik op het terrein?</summary>
          <p>Alleen met je bankkaart of je smartphone. Cash wordt niet aanvaard.</p>
        </details>
        <details>
          <summary>Kan ik mijn ticket doorverkopen?</summary>
          <p>Ja, via de officiële ticketshop. Andere tickets worden aan de ingang geweigerd.</p>
        </details>
        <details>
          <summary>Is het festival toegankelijk met een rolstoel?</summary>
          <p>Ja. Er is een verhoogd platform aan elk podium en een aangepast sanitair blok.</p>
        </details>
      </section>
    </div>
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
