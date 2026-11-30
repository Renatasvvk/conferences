# Konferencijos – SD2

Renatas Levdanskij, PIT-22-I-NT

- Klientas mato planuojamas konferencijas ir gali į jas registruotis.
- Darbuotojas mato visas konferencijas ir jų dalyvius.
- Administratorius valdo konferencijas ir redaguoja naudotojus.

## Pirmasis paleidimas

Reikia PHP 8.2 arba naujesnio su įjungtu `pdo_sqlite`, Composer, Node.js (20.19 ar naujesnio 20.x arba 22.12 ar naujesnio) ir npm. Komandas vykdykite projekto `conferences` aplanke.

```powershell
composer install
npm ci
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
php artisan migrate --seed
```

`php artisan migrate --seed` paleiskite įrengdami demonstracinę bazę. Jei tęsiate su anksčiau sukurtu SD1 `.env` failu, jame nustatykite `DB_CONNECTION=sqlite` ir palikite turimą `APP_KEY`. SQLite failo numatytoji vieta yra `database/database.sqlite`. Toliau diegiant migracijas jau naudojamoje bazėje pakanka `php artisan migrate`.

Jei VS Code terminalas neranda PHP, perkraukite VS Code po to, kai į naudotojo „Path“ įtraukėte PHP katalogą. Vienam „PowerShell“ terminalui, naudojant XAMPP, pakanka `$env:Path = 'C:\xampp\php;' + $env:Path`. Jei „PowerShell“ neleidžia paleisti `npm.ps1`, naudokite `npm.cmd`.

## Kasdienis paleidimas

1. Pirmame terminale paleiskite `php artisan serve`.
2. Antrame terminale paleiskite `npm run dev`.
3. Naršyklėje atverkite [127.0.0.1:8000](http://127.0.0.1:8000).

Paruoštiems CSS ir JS failams sukurti naudokite `npm run build`. Testams paleisti naudokite `php artisan test`. Testai naudoja atskirą SQLite bazę atmintyje.

## Vietinės demonstracinės paskyros

Visų lentelės paskyrų slaptažodis yra `Konferencija123`. Šios paskyros skirtos demonstracijai vietiniame kompiuteryje.

| Vaidmuo | El. paštas |
| --- | --- |
| Klientas | `renatas@example.test` |
| Klientas | `jonas@example.test` |
| Darbuotojas | `ona@example.test` |
| Administratorius | `petras@example.test` |

Demonstracijai prisijunkite kaip klientas ir užsiregistruokite į planuojamą konferenciją. Atsijunkite ir prisijunkite kaip darbuotojas. Atverkite tos konferencijos dalyvių sąrašą. Tada administratoriaus paskyra parodykite konferencijos kūrimą, redagavimą ir naudotojo duomenų atnaujinimą.

## SQLite peržiūra

Atverkite `database/database.sqlite` SQLite peržiūros įrankyje. Peržiūrai terminale paleiskite `php artisan tinker`. Šios užklausos parodo konferencijų dalyvius ir naudotojų vaidmenis.

```php
App\Models\Conference::with('participants')->get();
App\Models\User::with('roles')->get();
```

`users_roles` susieja naudotojus su vaidmenimis. `users_conferences` saugo klientų registracijas į konferencijas. `.env` ir vietinis SQLite failas yra ignoruojami Git.
