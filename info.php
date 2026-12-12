<?php
require_once 'functions.php';

$title = 'Info';
$page = 'info';

require 'partials/header.php';
?>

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

<?php require 'partials/footer.php'; ?>
