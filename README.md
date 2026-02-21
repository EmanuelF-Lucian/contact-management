# Contact Manager

A simple contact management app I built while learning Laravel + Inertia + Vue.

## What it does

- Create and organize contacts (name, email, phone, company, address)
- Group contacts into custom categories (Work, Personal, Family, etc.)
- Search contacts by name or email
- Filter contacts by category
- Dashboard with stats and charts
- Delete protection with confirmation dialogs

## Tech stack

- Laravel 12 (official Vue starter kit)
- Inertia.js v2
- Vue 3 (Composition API) + TypeScript
- Tailwind CSS + shadcn-vue components

## Notes

This is a learning project, not production code. The welcome page was AI-generated just to replace Laravel's default landing page.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
```

Default users are seeded with contacts for testing.
