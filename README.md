# School management system

A Laravel + Livewire administration panel for a school, in Arabic and English: grades, levels and classrooms, teachers with their reference data, and a parents module, all behind localized and authenticated routes.

## Features

- **Bilingual UI (Arabic / English)** - `mcamara/laravel-localization` puts the locale in the URL (`/en/grades`, `/ar/grades`), and `lang/ar` + `lang/en` hold the validation and flash messages for both languages.
- **School structure** - grades, levels (each belonging to a grade) and classrooms, each with index, create, edit and delete plus server-side search; levels and classrooms also support bulk delete of selected rows.
- **Teachers** - full CRUD with specialization, gender, blood type, nationality and religion reference tables, plus a many-to-many relation between teachers and classrooms.
- **Parents** - a Livewire component (`app/Livewire/Parent/Index.php`) that handles the listing with search, sorting and pagination, and a multi-step add/edit form with photo upload and validation, without leaving the page.
- **Repository pattern** - teachers are read and written through `TeacherInterface`, bound to `TeacherRepositorieInterface` in `RepoServiceProvider`, so the controller never touches Eloquent directly.
- **Form requests** - validation rules live in `app/Http/Requests` for grades, levels, classrooms and teachers.
- **Flash messages** - `php-flasher` for success and error toasts, translated per locale.
- **Authentication** - Laravel Breeze: registration, login, email verification, password reset and profile management; every application route sits behind `auth` and `verified`.

## Stack

| | |
|---|---|
| Language | PHP 8.3+ |
| Framework | Laravel 13 (`laravel/framework ^13.8`) |
| Components | Livewire 4.3, Blade |
| Localization | `mcamara/laravel-localization` 2.4 |
| Notifications | `php-flasher/flasher-laravel` 2.6 |
| Front end | Bootstrap 5, Tailwind CSS 3, Alpine.js, Sass, Vite 8 |
| Tests | Pest 4 |

## Routes

| Route | Purpose |
|---|---|
| `/` | redirects to the dashboard |
| `/{locale}/dashboard` | dashboard |
| `/{locale}/grades` + create/edit/delete | grades |
| `/{locale}/grades/search`, `/{locale}/grades/{grade}/levels` | grade search, levels of a grade |
| `/{locale}/levels` + create/edit/delete, `/search`, bulk delete | levels |
| `/{locale}/classrooms` + create/edit/delete, `/search`, bulk delete | classrooms |
| `/{locale}/teachers` + create/edit/delete, `/search`, bulk delete | teachers |
| `/{locale}/my-parents` | parents (Livewire) |

## Running locally

```bash
git clone https://github.com/Eng-Ahmed-Mostafa/school_management_system.git
cd school_management_system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

`.env.example` uses SQLite, so no database server is needed. Register a user from `/register` and verify the email (or set `MAIL_MAILER=log` and read the verification link from `storage/logs/laravel.log`) to reach the dashboard. Set `APP_LOCALE` to `ar` or `en` for the default language; the URL prefix always wins.

## What the project demonstrates

- Localized routing and translations instead of a single-language admin panel.
- Livewire for a stateful multi-step form with file uploads, search, sorting and pagination in one component.
- Repository pattern with dependency injection, so controllers depend on an interface.
- Bulk operations and server-side search built on top of standard resource controllers.
