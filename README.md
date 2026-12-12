# Webdev met PHP

Een template van een consultancybedrijf: negen HTML-pagina's met telkens dezelfde head, header en footer. Wil je één link in het menu aanpassen, dan pas je negen bestanden aan. Dat los je op met PHP en `require`.

Hoort bij les 6 van Web Development Basics: [PHP basics PT2](https://slides.mctantwerp.be/nl/web-development-basics/06-php-basics-2), het hoofdstuk over include en require.

## Starten

1. Accepteer de uitnodiging op GitHub (via de mail of github.com/notifications).
2. Clone de repo in je Herd-map: `git clone <url> webdev-met-php`
3. Open http://webdev-met-php.test

## De opdracht

1. Hernoem elke pagina van `.html` naar `.php`. Pas ook alle links mee aan: het menu, het logo, de footer en de formulieren.
2. Haal de head en de header uit één pagina (alles van `<!DOCTYPE html>` tot en met `</header>`) en zet ze in `partials/header.php`. Doe hetzelfde met de footer en alles wat erna komt (van `<footer` tot en met `</html>`) in `partials/footer.php`.
3. Vervang die stukken in elke pagina door een `require`.
4. Zet bovenaan elke pagina een `$title` en toon die in de `<title>`, bijvoorbeeld `About Us · My consulting website`. Escape hem met `htmlspecialchars`, of met je eigen `e()` uit een `functions.php`.
5. Zet bovenaan elke pagina een `$page` en geef het juiste item in het menu de class `current`, met een ternary. Bij een dropdown (Service, Projects, Blog) krijgt het hoofditem de class.
6. Niet elke pagina heeft dezelfde header en footer. Sommige headers hebben de class `style-three` erbij, sommige footers `style-two`. Los dat op met een variabele en `??`, zodat een pagina die niets zet de gewone versie krijgt.
7. Commit na elke stap.

## Klaar als

- er geen `.html` meer in je repo staat en elke link in het menu en de footer werkt
- de header en de footer maar één keer bestaan, in `partials/`
- elke pagina een eigen `<title>` heeft
- het menu op elke pagina het juiste item markeert, en maar één
- elke pagina er nog precies hetzelfde uitziet als voor je begon, ook de varianten van de header en de footer

## Tips

- Een partial ziet de variabelen van de pagina die hem inlaadt. Zet `$title` en `$page` dus vóór de `require`.
- Een link naar een `.html` vergeten? Zoek in VS Code over alle bestanden op `.html"` (Cmd of Ctrl, Shift, F).
- Een lege of halve pagina? Kijk eerst naar het pad in je `require`.
- De formulieren (contact, nieuwsbrief, offerte) doen nog niets. Formulieren verwerken komt in de les over HTTP methods.
