# Konferencijų sistema

Laravel 12 projektas konferencijoms peržiūrėti ir administruoti. Svečiai gali
matyti sąrašą ir peržiūros puslapius. Prisijungę administratoriai gali kurti,
redaguoti ir šalinti konferencijas. Sąsają galima perjungti tarp LT ir EN.
Konferencijų pavadinimai bei aprašai rodomi tokie, kokie įvesti duomenų bazėje.

## Vietinis paleidimas

Reikia PHP 8.2 ar naujesnio su PDO MySQL, Composer, Node.js su npm ir MariaDB
arba MySQL. Vietiniame XAMPP projekte MariaDB naudotas 3307 prievadas.

1. Paleiskite MariaDB ir sukurkite tuščią `conference_manager` duomenų bazę.
2. Nukopijuokite `.env.example` į `.env` ir nustatykite savo `DB_*` reikšmes.
   Jei jūsų prievadas yra 3306, pakeiskite `DB_PORT`.
3. Projekto kataloge vykdykite:

   ```text
   composer install
   php artisan key:generate
   php artisan migrate --seed
   npm ci
   npm run build
   php artisan admin:create
   php artisan serve
   ```

4. Atidarykite terminale nurodytą adresą. Prisijunkite paskyra, kurią sukūrėte
   komanda `admin:create`. „Seeder“ sukuria tris pavyzdines konferencijas.

Jei PowerShell blokuoja `npm.ps1`, naudokite `npm.cmd ci` ir
`npm.cmd run build`. Norint paleisti testus, reikia PHP PDO SQLite plėtinio.
Paleiskite `php artisan test`. Testai naudoja atmintyje laikomą SQLite DB.
