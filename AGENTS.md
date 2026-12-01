# AGENTS.md

## What this is

Laravel 13 (PHP 8.5) app for a single-owner kos (Indonesian boarding house) management system. Scope: rooms, tenants and occupancies, invoices and payments, owner dashboard, and a public room catalog with WhatsApp links. The source of truth for features and priorities is `.agents/prd.md` (Indonesian, P0/P1).

`.agents/design-md-sistema-de-monitoreo-el-ctrico-wattvision-DESIGN.md` is the visual reference behind `DESIGN.md`, not a product spec. `DESIGN.md` adapts its palette and layout language to this app; do not take scope, data model, copy, or electrical-domain details from the original.

The repo is still the bare Laravel scaffold: `routes/web.php` only has `/`, and the only domain model is `User`. Auth, controllers, models, and views for the product do not exist yet.

## Stack and environment

- Local dev uses Lerd (`.lerd.yaml`): PHP 8.5, MySQL, Redis, Mailpit. `.env` points at `lerd-mysql` / database `kos_project` and `https://kos-project.test`; do not replace it with `.env.example`, which is the stale SQLite/localhost template.
- Frontend is Blade + Tailwind CSS 4 through Vite. No JS framework, UI kit, or component library is installed. Tailwind is configured in `resources/css/app.css` (`@theme`); there is no `tailwind.config.js`.
- Routing is web and console only. There is no `routes/api.php`.
- No CI, pre-commit hooks, or `opencode.json` in the repo.

## Commands

- `composer setup`: install PHP and JS dependencies, create `.env`, generate the app key, migrate, and build assets.
- `composer dev`: runs `php artisan dev`, which supervises the PHP server, queue listener, Pail logs, and Vite. `php artisan dev:list` shows the processes. It does not start MySQL, Redis, or Mailpit; those come from Lerd.
- `npm run dev` / `npm run build`: Vite only.
- `composer test` or `php artisan test`: full suite (clears config first). Tests use SQLite `:memory:` from `phpunit.xml`, so they do not need MySQL.
- Single test: `php artisan test --filter=ExampleTest` or `php artisan test tests/Feature/ExampleTest.php`.
- `vendor/bin/pint` formats; `vendor/bin/pint --test` checks. This is the only configured linter/formatter. No typechecker or JS test runner.
- `php artisan migrate:fresh --seed` rebuilds the dev MySQL database; the seeder creates `test@example.com`.

## Conventions and traps

- Read `DESIGN.md` before any UI work, then load the antislop skills listed below. The desktop-first rule in its Layout section is an explicit owner override of antislop R-03 for the owner shell, not an oversight.
- UI target is desktop-first for the owner shell (1024px and up). Tablet widths (640 to 1023px) keep the designed layout. Below 640px the owner shell only has to avoid breaking: one column, no horizontal overflow, and the rail becomes a labelled menu drawer. Do not build mobile-only patterns for the owner shell (bottom navigation, tables converted to cards, reordered KPIs, sticky bottom CTA). The public catalog at `/` and `/kamar/{id}` stays mobile-first because visitors open it from WhatsApp.
- Follow the Laravel 13 model style in `app/Models/User.php`: `#[Fillable([...])]` and `#[Hidden([...])]` attributes, not `$fillable` / `$hidden` properties.
- User-facing product copy is Indonesian per the PRD, even though `APP_LOCALE` is still `en`.
- The public catalog must never expose tenant identity or phone data (PRD privacy requirement).
- When tests run from an agent session, `laravel/pao` may wrap PHPUnit output in one JSON line (for example `{"tool":"phpunit",...}`). That is expected, not a broken test run.
- `CLAUDE.md` still contains the old Laravel Boost bootstrap. This file supersedes it; Boost is not a dependency and should not be installed.

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, code comments, or a pixel clone from a reference, read these installed skill files directly (use these paths even if a same-named global skill exists):
- Core filter, always on: `antislop`: `.opencode/skills/antislop/SKILL.md`
- UI / visual: `antislop-ui`: `.opencode/skills/antislop-ui/SKILL.md`
- Code comments: `antislop-code`: `.opencode/skills/antislop-code/SKILL.md`
- Copy & text: `antislop-copywriting`: `.opencode/skills/antislop-copywriting/SKILL.md`
- People: `antislop-human`: `.opencode/skills/antislop-human/SKILL.md`
- Mobile / responsive: `antislop-layoutmobile`: `.opencode/skills/antislop-layoutmobile/SKILL.md`
- Pixel clone or measured design spec: `antislop-pixel`: `.opencode/skills/antislop-pixel/SKILL.md`
Before starting, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: `npx antislop-ai --update`, or run `npx antislop-ai` and pick Overwrite them.
<!-- antislop:end -->
