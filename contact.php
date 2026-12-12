<?php
require_once 'functions.php';

$title = 'Contact';
$page = 'contact';
$footerClass = 'site-footer--compact';

require 'partials/header.php';
?>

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

<?php require 'partials/footer.php'; ?>
