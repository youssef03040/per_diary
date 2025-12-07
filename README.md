# Dagboek

Eenvoudige PHP dagboek-applicatie met gebruikersregistratie, inloggen en het beheren van persoonlijke notities.

## Installatie

1. Importeer `database.sql` in je MySQL-server om de database en tabellen aan te maken.
2. Pas indien nodig de database-gegevens aan in `config.php`.
3. Plaats dit project in de webroot van je PHP-server (bijv. Laragon of XAMPP).
4. Navigeer in de browser naar `http://localhost/Dagboek/`.

## Functionaliteit

- Registreren met e-mailadres en wachtwoord (hashed opgeslagen).
- Inloggen en uitloggen met PHP-sessies.
- Dagboeknotities toevoegen en verwijderen.
- Notities worden per gebruiker opgeslagen en chronologisch weergegeven.

