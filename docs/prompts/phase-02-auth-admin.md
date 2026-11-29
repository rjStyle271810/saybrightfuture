# Phase 2: Authentication, RBAC & Apex Shadcn Admin Shell

## Objectives
- Create database migrations for:
  - `roles` (Superadmin, Admin, Editor, Author, Subscriber)
  - `users` (with `role_id`, status, profile details)
  - `permissions` and `role_permissions`
- Seed initial development users (Superadmin, Admin, Editor, Author, Subscriber).
- Implement Authentication:
  - Login view & action (`/admin/login`)
  - Logout action (`/admin/logout`)
  - Session security & auth middleware
- Build Admin Shell inspired by Apex Shadcn (`https://apex-shadcn.dashboardpack.com/`) using Bootstrap 5 and custom CSS:
  - Sticky topbar with user dropdown and theme toggle
  - Collapsible sidebar with navigation links
  - **MANDATORY**: Incorporate frontend HTML brand mark and logo (`sayo.svg` / SVG sun icon) with the brand name `Sayo Bright Future`
  - Dashboard view (`/admin`) displaying summary metric widgets (Total Inquiries, Total Pages, Total Services, Active Users), recent activity, and quick action cards.

## Acceptance Criteria
- Users can log in and log out securely.
- Only authorized users can access `/admin`.
- Superadmin has access to all sections.
- Admin dashboard renders cleanly on desktop, tablet, and mobile with the frontend logo.
