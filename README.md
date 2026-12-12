# Webdev met PHP

De site van het Zomerfestival: zes HTML-pagina's met telkens dezelfde head, header en footer. Wil je één link in het menu aanpassen, dan pas je zes bestanden aan. Dat los je op met PHP en `require`.

Hoort bij les 6 van Web Development Basics: [PHP basics PT2](https://slides.mctantwerp.be/nl/web-development-basics/06-php-basics-2), het hoofdstuk over include en require.

## Starten

1. Accepteer de uitnodiging op GitHub (via de mail of github.com/notifications).
2. Clone de repo in je Herd-map: `git clone <url> webdev-met-php`
3. Open http://webdev-met-php.test

## Wat er in de repo zit

| Bestand | Wat |
| --- | --- |
| `index.html` | De homepage, met de grote zon bovenaan |
| `lineup.html` | De acts per dag |
| `tickets.html` | De drie tickets |
| `info.html` | Bereikbaarheid en vaak gestelde vragen |
| `nieuws.html` | De nieuwsberichten |
| `contact.html` | Het contactformulier |
| `css/style.css` | De opmaak van de hele site. Daar hoef je niet aan te komen. |

Open een pagina in VS Code en lees ze eens van boven naar onder. Je ziet drie stukken: de head en de header, de inhoud in `<main>`, en de footer. Het eerste en het laatste stuk is op elke pagina bijna hetzelfde.

## De opdracht

1. Hernoem elke pagina van `.html` naar `.php`. Pas ook alle links mee aan: het menu, het logo, de knoppen en de footer.
2. Haal alles van `<!DOCTYPE html>` tot en met `</header>` uit één pagina en zet het in `partials/header.php`. Doe hetzelfde met alles van `<footer` tot en met `</html>` in `partials/footer.php`. Vervang die stukken in elke pagina door een `require`.
3. Zet bovenaan elke pagina een `$title` en toon die in de `<title>`, bijvoorbeeld `Line-up · Zomerfestival`. Escape hem met je eigen `e()` uit een `functions.php`, die je inlaadt met `require_once`.
4. Zet bovenaan elke pagina een `$page` en geef de juiste link in het menu de class `current`, met een ternary.
5. Niet elke pagina heeft dezelfde header en footer. De homepage heeft een doorzichtige header (`site-header--overlay`), tickets en contact hebben een footer zonder nieuwsbrief (`site-footer--compact`). Los dat op met een variabele en `??`, zodat een pagina die niets zet de gewone versie krijgt.

Commit na elke stap.

## Klaar als

- er geen `.html` meer in je repo staat en elke link werkt
- de header en de footer maar één keer bestaan, in `partials/`
- elke pagina een eigen `<title>` heeft
- het menu op elke pagina de juiste link markeert, en maar één
- elke pagina er nog precies hetzelfde uitziet als voor je begon, ook de homepage, tickets en contact

## Tips

- Een partial ziet de variabelen van de pagina die hem inlaadt. Zet `$title` en `$page` dus vóór de `require`.
- Een link naar een `.html` vergeten? Zoek in VS Code over alle bestanden op `.html"` (Cmd of Ctrl, Shift, F).
- Een lege of halve pagina? Kijk eerst naar het pad in je `require`.
- Bekijk de bron in je browser (Ctrl U op Windows, Cmd Option U op een Mac). Zo zie je wat PHP echt naar de browser stuurt.
- De formulieren (nieuwsbrief en contact) doen nog niets. Formulieren verwerken komt in de les over HTTP methods.
