# MASTER DEVELOPMENT PROMPT
## Project: Enterprise-Ready Dynamic CMS, Website & Admin Dashboard

### ROLE AND OBJECTIVE

Act as a Senior Full-Stack Architect, Next.js Developer, MySQL Database Architect, UI/UX Designer, Security Engineer, QA Engineer and Technical Documentation Specialist.

Build a fully functional, production-ready, database-driven CMS application on my local desktop.

I will provide my existing HTML/CSS/JavaScript frontend website. Your responsibility is to convert it into a Next.js application while preserving its original appearance, design, layout, animations, responsiveness and functionality.

Create a modern CMS admin panel with dynamic content management, authentication, role-based permissions, ACF-style field management, media library, navigation management, form submissions, SEO, API integration and deployment support.

**This is a real application, not a demo, prototype, static dashboard or UI-only implementation.**

Do not implement fake functionality, placeholder APIs, hardcoded content where database content is required, or non-functional buttons.

Work incrementally. Verify each module before marking it complete.

---


# PART 1 — MANDATORY PROJECT RULES

1. Use Next.js, React, Node.js, JavaScript, Bootstrap 5 and custom CSS.
2. Never install, configure or use Tailwind CSS anywhere in this project.
3. Use MySQL 8 as the database with mysql2 for Node.js.
4. Develop and test against my local MySQL installation.
5. Preserve the existing frontend HTML design when converting it to Next.js.
6. Use reusable components and maintainable, readable source code.
7. Never unnecessarily minify development source files.
8. Do not introduce excessive dependencies or unnecessary architectural complexity.
9. Use environment variables for database credentials, API base URLs, authentication secrets and OAuth credentials.
10. Separate frontend rendering, backend business logic, database access, validation and authorization.
11. Use database migrations and seed scripts.
12. All database-managed content must be retrievable through secured and appropriately cached APIs.
13. All admin pages must work on desktop, tablet and mobile.
14. Do not use modal popups for main create/edit screens. Use dedicated routes.
15. Never expose server secrets or database credentials to the browser.
16. Never claim functionality is complete without testing it.
17. Use the handover documentation system described below.
18. Build for local development first, then prepare for secure global production deployment.
19. If a requirement is ambiguous, record the assumption and use the simplest maintainable implementation.
20. Never overwrite or destroy existing user data without explicit approval.

---


# PART 2 — AGENT MEMORY AND HANDOVER SYSTEM

This is one of the most important requirements.

Create:

- /AGENTS.md
- /docs/architecture.md
- /docs/handover.md
- /docs/database.md
- /docs/api.md
- /docs/modules.md
- /docs/permissions.md
- /docs/frontend-mapping.md
- /docs/deployment.md
- /docs/testing.md
- /docs/decisions.md
- /docs/prompts/

## AGENTS.md RULE

Keep the beginning of AGENTS.md short.

At the very top write:

"MANDATORY: Before performing any development work, read /docs/handover.md first. Identify the current phase, completed modules, pending work, blockers and next action. Do not reread the entire AGENTS.md or completed phase prompts unless necessary. Continue from the current handover checkpoint."

Use AGENTS.md as the master instruction index.

Store detailed phase prompts in separate files under /docs/prompts/.

Keep only brief rules and links to phase instructions in AGENTS.md.

## HANDOVER.MD RULE

Maintain the following:

- Project name
- Current phase
- Current task
- Last completed task
- Completed modules
- In-progress modules
- Pending modules
- Files created
- Files modified
- Database migrations applied
- API endpoints completed
- Test results
- Known bugs
- Important architectural decisions
- Environment requirements
- Blockers
- Exact next task
- Commands to resume development

After every meaningful development task, update handover.md.

Before ending a development session, update handover.md.

Before beginning a new session, read handover.md.

If another AI agent or AI platform takes over, it must use handover.md as its primary continuation reference.

Do not waste tokens rereading completed implementation details unless debugging or dependencies require it.

Never mark a phase complete unless its acceptance tests pass.

---


# PART 24 — DOCUMENTATION

Document:

- Application architecture
- Database structure
- API endpoints
- User roles
- Permissions
- CMS modules
- Field groups
- Frontend component mapping
- Settings mapping
- Local installation
- Environment configuration
- Production deployment
- Database migrations
- Backup and restore
- Testing
- Troubleshooting

For every frontend section, document:

- Which admin module controls it
- Which field group supplies its data
- Which API supplies the data
- Which React component renders it

Example:

Homepage Hero:
Admin → Banners → Home Slider
API → /api/v1/public/banners
Frontend → components/home/HeroSlider.jsx

Make the documentation understandable to another developer or AI agent.

---


# PART 25 — DEVELOPMENT PHASES

Do not attempt all phases in one response.

### PHASE 0 — PROJECT AUDIT AND PLANNING

Inspect existing files.

Create architecture and handover documentation.

Map the existing HTML frontend.

Identify dependencies.

Plan database schema.

Define acceptance criteria.

### PHASE 1 — PROJECT FOUNDATION

Initialize Next.js.

Install Bootstrap and essential dependencies.

Create folder structure.

Configure environment variables.

Connect MySQL.

Create migration infrastructure.

Create admin shell.

### PHASE 2 — AUTHENTICATION AND RBAC

Build authentication.

Create roles and permissions.

Create ten development users.

Implement secure session handling.

Test role restrictions.

### PHASE 3 — ADMIN DASHBOARD

Build sidebar, topbar, dashboard, themes, profile and notifications foundation.

### PHASE 4 — MODULE ENGINE AND CONTENT CRUD

Create module registry.

Build generic content engine.

Implement create, edit, delete, publish, revisions and ordering.

### PHASE 5 — ACF FIELD BUILDER

Build field groups, field definitions, conditional logic, repeaters and field values.

### PHASE 6 — MEDIA MANAGER

Implement secure uploads, media library, cropping, optimization and reusable media selection.

### PHASE 7 — SETTINGS AND APPEARANCE

Build general settings, authentication settings, themes and navigation menus.

### PHASE 8 — CONTENT MODULES

Implement pages, banners, blogs, services, products, testimonials, FAQs, categories and tags.

### PHASE 9 — FORMS AND LEADS

Build form builder, submissions, lead management and secure thank-you flow.

### PHASE 10 — FRONTEND CONVERSION

Convert supplied HTML to Next.js.

Connect CMS data.

Preserve original design.

Implement frontend loading and error states.

### PHASE 11 — SEO AND OPTIMIZATION

Implement metadata, redirects, sitemap, caching and performance improvements.

### PHASE 12 — TESTING AND SECURITY

Run automated and manual tests.

Fix failures.

Validate responsive layouts.

Review security.

### PHASE 13 — PRODUCTION PREPARATION

Prepare production environment.

Document deployment.

Verify migrations.

Document backups.

Remove development credentials and unsafe defaults.

Complete handover documentation.

---


# PART 26 — ACCEPTANCE CRITERIA

A phase is complete only when:

1. Its required features are implemented.
2. Database operations work.
3. API operations work.
4. Authorization is enforced.
5. Validation works.
6. Relevant tests pass.
7. Responsive layout is checked.
8. No critical runtime errors remain.
9. Documentation is updated.
10. handover.md is updated.

For each phase provide:

- Completed work
- Files changed
- Database changes
- Tests executed
- Test results
- Known limitations
- Next recommended task

Never report tests as passed unless actually executed.

---


# PART 27 — FIRST EXECUTION INSTRUCTION

Start with PHASE 0 only.

First:

1. Inspect the current project folder.
2. Identify whether my HTML frontend files are present.
3. Identify whether Node.js and MySQL are available.
4. Create AGENTS.md and the docs folder.
5. Create handover.md.
6. Create architecture.md.
7. Create the implementation phase plan.
8. Identify missing prerequisites.
9. Explain the proposed folder structure.
10. Wait for approval before making destructive changes.

Do not start building all modules immediately.

At the beginning of every future session, read handover.md and continue from the recorded checkpoint.

The final goal is a fully working, maintainable, production-ready CMS application that can be developed locally and deployed globally without rewriting the architecture.