# Deployment plan

## Local development

Node.js 24.22.3 and npm 12.2.3 were observed. Confirm the selected Next.js release supports the installed runtime when Phase 1 pins dependencies. Wamp's discovered MySQL binary is 9.1.0. The running Windows services alone do not establish MySQL 8 availability. Locate or provision a separate MySQL 8 instance, keep existing Wamp data intact, and verify the server version and connectivity using an application account. Keep development and disposable test databases separate.

Phase 1 will commit an environment template and lockfile. Document all required settings, including database host, port, name, user and password, authentication secret and URL, OAuth provider credentials and public API base URL. Set a trusted, absolute public origin for canonical and social metadata. Configure mail delivery before exercising verification and reset email flows. Keep environment secrets and generated development credentials in ignored local files.

## Production preparation

Deploy the production build to a Node.js host behind HTTPS and connect it to MySQL 8. Give the runtime database account only the privileges needed by the application and run migrations with a separate deployment account. Use persistent media storage and public URLs for approved social thumbnails. Configure production mail, OAuth callback URLs and the public origin before release.

Verify build and startup in staging. Verify migrations on a disposable database and rehearse restoration of the database and stored media. Take coordinated backups before production migrations. Record backup retention, restoration steps and an application rollback path. Review migration compatibility before rolling back an application release. Verify HTTPS, host configuration, secure cookies and the absence of development accounts and credentials.

After release, check the sitemap, canonical URLs, representative legacy redirects and unauthenticated access to social thumbnails. Run the full route metadata check from the [test plan](testing.md).

## Local Phase 1 startup

From the project directory, install locked dependencies with `npm.cmd ci`. Set the runtime and migrator account values in the ignored `.env.local` using `.env.example` as a template. Run `npm.cmd run db:migrate`, then `npm.cmd run dev` and open `http://127.0.0.1:3000/admin`.

The Wamp workspace is under Apache's document root. Its `.htaccess` denies direct Apache access to the project files. Next.js serves the app on its own loopback listener. Keep the project and secrets outside any public document root in production.

## Phase 2 local login and provider setup

The local development seed writes generated credentials to ignored `data/login-credentials.local.md`. Run the seed only for a local development schema and use the sign-in page at `/auth/login`. The local email transport writes verification, reset and invitation messages to ignored `storage/auth-mail/`. Configure SMTP for real mail delivery.

Set `AUTH_URL` to the exact browser origin used for OAuth. Register callbacks ending in `/api/v1/auth/oauth/google/callback` and `/api/v1/auth/oauth/github/callback` with their respective providers. Set each provider's client ID and secret in the runtime environment. Unconfigured provider buttons are hidden.
