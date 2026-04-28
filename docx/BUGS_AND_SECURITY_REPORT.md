# Bug & Security Report

## 1. Wazuh Integration

### [app/Services/WazuhClient.php](app/Services/WazuhClient.php#L35-L43)
- **Issue:** Password is decrypted if possible, but if decryption fails, the raw value is used. If the database is compromised or the value is not encrypted, plaintext credentials may be used.
- **Risk:** Sensitive credentials may be exposed or misused if not properly encrypted.
- **Recommendation:** Enforce encryption for all stored credentials and fail securely if decryption fails.

### [app/Services/WazuhClient.php](app/Services/WazuhClient.php#L73-L74)
- **Issue:** JWT token is cached globally under a static key (`wazuh_jwt_token`). If multiple users or tenants exist, this may cause token mix-ups.
- **Risk:** Potential for token confusion or privilege escalation in multi-tenant scenarios.
- **Recommendation:** Use a more granular cache key, e.g., per user or per Wazuh instance.

### [app/Services/WazuhSyncService.php](app/Services/WazuhSyncService.php#L38-L69)
- **Issue:** Errors during agent sync are logged, but the process continues. If a large number of errors occur, logs may be flooded and some errors may go unnoticed.
- **Risk:** Operational issues may be missed; log flooding.
- **Recommendation:** Add error aggregation and alerting for repeated failures.

## 2. Authentication & User Management

### [app/Http/Controllers/Settings/UserManagementController.php](app/Http/Controllers/Settings/UserManagementController.php#L36-L41)
- **Issue:** Password is only updated if provided, but no password complexity or reuse checks are enforced.
- **Risk:** Weak or reused passwords may be set.
- **Recommendation:** Enforce password complexity and history checks.

### [app/Http/Controllers/Settings/UserManagementController.php](app/Http/Controllers/Settings/UserManagementController.php#L56-L62)
- **Issue:** Users can be deleted, but there is only a check to prevent self-deletion. No audit logging for user deletions.
- **Risk:** Lack of traceability for critical user management actions.
- **Recommendation:** Log all user deletions and changes for audit purposes.

### [app/Models/User.php](app/Models/User.php#L19-L27)
- **Issue:** `is_active` is a fillable attribute, but there is no check in authentication to prevent inactive users from logging in.
- **Risk:** Disabled users may still authenticate if not checked elsewhere.
- **Recommendation:** Add an `is_active` check in the authentication logic.

### [app/Http/Requests/Auth/LoginRequest.php](app/Http/Requests/Auth/LoginRequest.php#L54-L56)
- **Issue:** No check for `is_active` status during login.
- **Risk:** Inactive users can log in if their credentials are valid.
- **Recommendation:** Add a check to prevent inactive users from authenticating.

## 3. General Security & Logic

### [app/Services/TicketService.php](app/Services/TicketService.php#L52)
- **Issue:** When creating a ticket, the `created_by` field defaults to the first user in the database or ID 1.
- **Risk:** If the first user is not an admin or is deleted, tickets may be misattributed.
- **Recommendation:** Use a dedicated system user or ensure the fallback user is always valid.

### [app/Services/ActivityLogger.php](app/Services/ActivityLogger.php#L22-L23)
- **Issue:** Logs IP and user agent directly from the request without validation or sanitization.
- **Risk:** Potential for log injection if these fields are not sanitized.
- **Recommendation:** Sanitize or validate all user-supplied data before logging.

### [app/Http/Controllers/Settings/Integrations/WazuhSourceController.php](app/Http/Controllers/Settings/Integrations/WazuhSourceController.php#L39)
- **Issue:** Catches and silences exceptions when Wazuh is down, only storing the error message.
- **Risk:** May hide operational issues from administrators.
- **Recommendation:** Add alerting or admin notifications for integration failures.

---

**Note:** This report is not exhaustive but highlights the most critical and common issues found in the main PHP, Wazuh, authentication, and database logic files. Each item should be reviewed and addressed step-by-step.
