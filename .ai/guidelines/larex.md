# Localization

- Whenever you use a new translation key in the frontend or backend via `lang('group.key')`, make sure it also exists in `lang/localization.csv`.
- If the key doesn't exist, add a new entry following the same format as the existing rows.
- Export all localization strings via `php artisan larex:export`.
- If no `localization.csv` file is found, create it via `php artisan larex:import`.
- For more actions, read from https://raw.githubusercontent.com/Lukasss93/laravel-larex/refs/heads/master/README.md
