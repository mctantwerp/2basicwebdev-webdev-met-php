  <footer class="site-footer <?= $footerClass ?? '' ?>">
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
