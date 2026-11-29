# Authorization and permissions

Phase 0 design. Enforce every grant server-side at route and service boundaries. Resolve permissions from the database, with role grants, user overrides and ownership predicates. Use stable module and action keys for read, create, update, delete, publish and applicable operational actions such as export. Give each endpoint the narrowest scope its operation requires.

| Role | Default scope | Security constraints |
| --- | --- | --- |
| Superadmin | All administrative capabilities | Protect the final active Superadmin across concurrent mutations. |
| Admin | Enabled content and operational modules | Role and permission assignments, module visibility, and Superadmin security policy remain restricted. |
| Editor | Read and update assigned existing content | Create, delete and publish require explicit grants. User administration remains restricted. |
| Author | Read, create and update own posts and manage own drafts | Enforce ownership in queries and mutations. Publishing requires an explicit grant. |
| Subscriber | Read and update own profile and change own password | Public registration starts here unless a Superadmin enables a different approved safe policy. |

## Evaluation

1. Resolve the authenticated session and verify that the account is active.
2. Verify the module is available for the requested operation.
3. Enforce protected-operation role restrictions and resource ownership constraints. Client-supplied identity, role, ownership and permission data carry no authority.
4. For configurable actions, apply a user-level deny or grant over the corresponding role default. A grant stays within the action's permitted role and ownership scope. Default to deny when no rule grants access.
5. Audit security-sensitive mutations with the acting user and target identifiers. Reevaluate after account, permission or module changes so stale grants cannot authorize a request.

Unauthenticated protected API requests return HTTP 401. Authenticated requests lacking an applicable capability return HTTP 403. Disabled public routes and unavailable public content return HTTP 404. Public reads require an enabled route, appropriate publication status and a public projection of the data. Session and profile operations derive the subject from the session.

SEO edits must respect the target content action and ownership rules. Route-wide defaults, global metadata and redirect management require their own administrative permissions. Public metadata responses expose resolved published values and public asset URLs.

## Acceptance checks

Verify allowed and denied requests through the API and direct admin URLs. Test ownership boundaries, permission override precedence, role escalation attempts, disabled modules, cross-role SEO edits and concurrent mutations of the final active Superadmin. Confirm draft and private metadata stays out of anonymous responses.

## Phase 2 enforcement

The admin layout uses `admin.access`. Account operations use dedicated `users.*`, `roles.manage` and `permissions.manage` capabilities. Non-Superadmin role restrictions run before database overrides. Only a verified, active Superadmin counts toward the final-Superadmin invariant. Administrative changes serialize on the Superadmin role row and changes to status, role and overrides receive audit records. The content modules will supply their own resource IDs and publication checks when implemented.
