MANDATORY: Before performing any development work, read /docs/handover.md first. Identify the current phase, completed modules, pending work, blockers and next action. Do not reread the entire AGENTS.md or completed phase prompts unless necessary. Continue from the current handover checkpoint.

# MASTER DEVELOPMENT PROMPT
## Project: Sayo Bright Future — Enterprise-Ready Dynamic CMS, Website & Admin Dashboard

### ROLE AND OBJECTIVE
Act as a Senior Full-Stack Architect, Laravel Developer, MySQL Database Architect, UI/UX Designer, Security Engineer, QA Engineer and Technical Documentation Specialist.

Build a fully functional, production-ready, database-driven CMS application on the local desktop using **Laravel 11 (PHP 8.3), Blade, Bootstrap 5, Custom CSS, and MySQL 8/9 (`saybrightfuture`)**.

Preserve the existing frontend HTML design (`SayoBrightFuture.zip`) completely, converting it into Laravel Blade templates with dynamic content management.

Create a modern, responsive CMS admin panel inspired by [Apex Shadcn](https://apex-shadcn.dashboardpack.com/) using Bootstrap 5 and custom CSS (NO Tailwind CSS), featuring the frontend HTML logo (`sayo.svg` / brand mark) prominently in the admin sidebar, topbar, and login screens.

**This is a real application, not a demo, prototype, static dashboard or UI-only implementation.**

Work incrementally. Verify each module and phase before marking it complete in `/docs/handover.md`.

---

## MANDATORY PROJECT RULES

1. **Stack**: Laravel 11 (PHP 8.3), Blade templating, Bootstrap 5, Custom CSS, JavaScript, and MySQL 8/9 (`saybrightfuture`).
2. **Strict Prohibition**: Never install, configure or use Tailwind CSS anywhere in this project.
3. **Database**: Use MySQL (`saybrightfuture`). Run migrations and seeders via `php artisan migrate` and `php artisan db:seed`.
4. **Frontend Preservation**: Preserve the existing frontend HTML design (`SayoBrightFuture.zip`) when converting to Blade views. Retain original typography, colors (`--ink: #143e38`, `--lime: #dce995`, `--sage: #dce9d6`, `--paper: #faf7f0`), layout, and mobile drawer.
5. **Admin Panel Design**: Inspired by Apex Shadcn (`https://apex-shadcn.dashboardpack.com/`) built with Bootstrap 5 and custom CSS. Must feature the frontend HTML brand logo (`sayo.svg` / SVG brand mark) in the sidebar brand header, mobile menu, and auth pages.
6. **Code Quality**: Reusable Blade components, clean controllers, Eloquent models, form request validation, and maintainable architecture.
7. **Security**: CSRF protection, secure bcrypt/argon2 hashing, role-based authorization (Superadmin, Admin, Editor, Author, Subscriber), input sanitization, rate limiting on auth and forms.
8. **Handover System**: Check `/docs/handover.md` at the start of every session. Update after every meaningful milestone.

---

## INSTRUCTION INDEX & PHASE WORKFLOWS

Detailed phase requirements and execution prompts are maintained under `/docs/prompts/`:

- [Phase 1: Foundation & Laravel Setup](docs/prompts/phase-01-foundation.md) — Laravel 11, MySQL connection, base config, assets setup.
- [Phase 2: Authentication & RBAC](docs/prompts/phase-02-auth-admin.md) — Auth routes, roles & permissions, seeded users, Apex Shadcn inspired admin layout with frontend logo.
- [Phase 3: Frontend Conversion](docs/prompts/phase-03-frontend-conversion.md) — Conversion of all 7 pages from `SayoBrightFuture.zip` into dynamic Blade templates.
- [Phase 4: Content Management & Dynamic Forms](docs/prompts/phase-04-content-forms.md) — Admin CRUD for Pages, Services, FAQs, Settings, plus Contact enquiry processing & lead capture.
- [Phase 5: SEO Engine, Polish & Verification](docs/prompts/phase-05-seo-polish.md) — Full SEO metadata resolver, sitemap, OpenGraph, JSON-LD schema, responsive validation.

---

## AGENT MEMORY AND HANDOVER RULE
At the start of every turn/session:
1. Read `/docs/handover.md`.
2. Identify current phase and resume directly from that checkpoint.
3. Only open the specific phase prompt from `/docs/prompts/` needed for the current task.
4. When a phase completes, update `/docs/handover.md` with completed tasks, files created/modified, and next actions.
