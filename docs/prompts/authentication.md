# PART 4 — AUTHENTICATION AND USER MANAGEMENT

Implement:

- Login
- Registration
- Forgot password
- Reset password
- Email verification
- Logout
- Session management
- Google OAuth
- GitHub OAuth
- Change password
- User profile
- Account status management
- Password reset token expiration
- Secure session expiration
- Rate limiting
- Login audit records

Use secure password hashing.

Never store plain-text passwords.

Registration must not allow public users to choose privileged roles.

Public registration defaults to Subscriber unless the Superadmin configures a different safe policy.

Google and GitHub authentication must securely link accounts and prevent unauthorized account takeover.

## ROLES

### SUPERADMIN

Full application access.

Can:

- Manage all modules
- Create users
- Edit users
- Disable users
- Assign and remove roles
- Grant and revoke module permissions
- Enable and disable modules
- Manage global settings
- Manage ACF field groups
- Manage menus
- Manage media
- Manage forms and leads
- Manage integrations
- Access audit logs
- Manage administrators

Protect the final active Superadmin account from accidental removal or demotion.

### ADMIN

Can manage all enabled CMS content modules and operational functions.

Cannot:

- Assign or change user roles
- Change another user's module permissions
- Enable or disable modules globally
- Modify Superadmin-only security settings
- Elevate their own privileges

### EDITOR

Permissions are configured by Superadmin.

Default behavior:

- View assigned modules
- Edit permitted existing content
- Update post data
- Cannot create new content by default
- Cannot delete content by default
- Cannot manage users
- Cannot change roles or permissions

Superadmin can grant or revoke specific editor capabilities.

### AUTHOR

Can:

- Create blog posts
- Edit own blog posts
- Update own blog posts
- Manage own drafts
- View own content

Cannot edit another author's posts or manage unrelated CMS modules.

Publishing permission must be explicitly configurable.

### SUBSCRIBER

Can:

- Login
- View own profile
- Update own profile
- Change own password

No default CMS editing privileges.

## PERMISSION ENGINE

Create database-driven RBAC.

Support:

- Roles
- Permissions
- Role permissions
- User-specific permission overrides
- Module permissions
- Own-content permissions
- Publish permissions
- Create, read, update and delete permissions

Enforce authorization on the server and API, not only by hiding interface elements.

Prevent privilege escalation and unauthorized direct URL access.

---

