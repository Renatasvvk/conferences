# Konferencijų sistema

Svetainių kūrimo technologijų savarankiškas darbas.

Studentas: Renatas Levdanskij\
Grupė: PIT-22-I-NT

## Apie projektą

Konferencijų registracijos ir valdymo sistema. Klientas gali registruotis į konferencijas, darbuotojas peržiūrėti dalyvius, o administratorius valdyti konferencijas ir naudotojus.

## Naudojamos technologijos

- PHP ir Laravel
- Blade
- Bootstrap
- Flatpickr
- SQLite
- Vite

## Projekto paruošimas

```bash
composer install
npm install
```

Sukurti `.env` failą pagal `.env.example` ir tuščią `database/database.sqlite` failą.

```bash
php artisan key:generate
php artisan migrate --seed
```

## Projekto paleidimas

```bash
php artisan serve
```

Kitame terminale paleisti Vite.

```bash
npm run dev
```

Svetainės adresas – [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Bandomosios paskyros

| Vaidmuo | El. paštas |
| --- | --- |
| Klientas | [renatas@example.test](mailto:renatas@example.test) |
| Darbuotojas | [ona@example.test](mailto:ona@example.test) |
| Administratorius | [petras@example.test](mailto:petras@example.test) |

Bandomųjų paskyrų slaptažodis – `Konferencija123`.
