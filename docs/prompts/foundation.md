# PART 5 — DATABASE AND INITIAL USERS

Use MySQL 8.

Create a normalized database schema with migrations, foreign keys and indexes.

Initial entities should include:

- users
- roles
- permissions
- role_permissions
- user_permission_overrides
- sessions
- accounts
- verification_tokens
- modules
- module_settings
- content_entries
- content_revisions
- content_categories
- categories
- tags
- media
- media_variants
- media_usages
- acf_field_groups
- acf_fields
- acf_field_values
- menus
- menu_items
- settings
- forms
- form_fields
- form_submissions
- notifications
- notification_read_states
- audit_logs
- redirects
- seo_metadata

Add other tables only when justified by actual requirements.

Create ten local development users with a useful mix of roles.

Create:

/data/login-credentials.example.md

This file should document development accounts without exposing real passwords.

Generate development credentials securely and store any actual local credentials only in an ignored local file:

/data/login-credentials.local.md

Add the local credentials file to .gitignore.

Never commit or deploy development credentials.

Never use seeded development passwords in production.

Use migration scripts instead of requiring manual database table creation.

---


# PART 19 — API ARCHITECTURE

Create versioned API routes.

Example:

/api/v1/public/pages
/api/v1/public/pages/[slug]
/api/v1/public/menus/[location]
/api/v1/public/settings

/api/v1/admin/pages
/api/v1/admin/media
/api/v1/admin/users
/api/v1/admin/modules
/api/v1/admin/field-groups
/api/v1/admin/forms
/api/v1/admin/submissions

Use consistent JSON responses.

Support:

- Validation errors
- Authentication errors
- Authorization errors
- Pagination metadata
- Search
- Sorting
- Filtering
- Consistent error codes

Use server-side authentication and authorization.

Public APIs must expose only public data.

Never expose draft content, private user details or sensitive form submissions through public APIs.

## ENVIRONMENT VARIABLES

Use:

- DATABASE_HOST
- DATABASE_PORT
- DATABASE_NAME
- DATABASE_USER
- DATABASE_PASSWORD
- AUTH_SECRET
- AUTH_URL
- GOOGLE_CLIENT_ID
- GOOGLE_CLIENT_SECRET
- GITHUB_CLIENT_ID
- GITHUB_CLIENT_SECRET
- NEXT_PUBLIC_API_BASE_URL

Add other variables when necessary.

Document each variable in .env.example.

Never place secrets in NEXT_PUBLIC variables.

Use environment-specific configuration for local and production deployments.

---


# PART 22 — SECURITY

Implement:

- Secure password hashing
- Secure cookies
- Session protection
- CSRF protection where applicable
- XSS protection
- Input validation
- SQL injection protection
- File upload validation
- Rate limiting
- Login attempt protection
- Secure password reset
- OAuth state validation
- Server-side RBAC
- Audit logging
- Least-privilege database credentials
- Environment secret protection

Use parameterized SQL queries.

Never trust client-provided role or permission data.

Do not expose stack traces or database errors publicly.

Include production security checks before deployment.

---

