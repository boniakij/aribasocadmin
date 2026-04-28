# Bugs and Security Report: Settings Modules

---

### 1. File: [app/Models/SystemSetting.php](app/Models/SystemSetting.php#L7-L24)
- **Issue:** No type casting or sanitization for values retrieved or stored. All values are returned as-is, which can lead to type confusion or injection if used unsafely elsewhere.
- **Severity:** Medium (potential for logic bugs, XSS if echoed unsanitized).

---

### 2. File: [app/Http/Controllers/Settings/UserManagementController.php](app/Http/Controllers/Settings/UserManagementController.php#L13-L100)
- **Issue:** No explicit authorization checks in controller methods (e.g., `store`, `update`, `destroy`, `toggleStatus`). Relies on route middleware, but method-level checks are best practice for defense-in-depth.
- **Severity:** Medium (defense-in-depth, privilege escalation if routes are misconfigured).
- **Issue:** No audit logging for user creation, updates, or deletions.
- **Severity:** Medium (accountability, traceability).
- **Issue:** Password is only updated if present, but no check for password reuse or strength beyond min length.
- **Severity:** Low (could be improved for security).

---

### 3. File: [resources/views/settings/users/create.blade.php](resources/views/settings/users/create.blade.php#L1-L60) and [resources/views/settings/users/edit.blade.php](resources/views/settings/users/edit.blade.php#L1-L60)
- **Issue:** No CSRF or XSS issues found (uses `@csrf` and Blade escaping).
- **Note:** No password strength meter or confirmation for password changes (usability/security improvement).

---

### 4. File: [app/Http/Controllers/Settings/AlarmSettingsController.php](app/Http/Controllers/Settings/AlarmSettingsController.php#L1-L120)
- **Issue:** File upload for alarm audio does not sanitize filename (`$file->getClientOriginalName()` used directly). This can allow path traversal or special character issues.
- **Severity:** High (potential for file overwrite, path traversal).
- **Issue:** No authorization checks in methods (relies on route middleware).
- **Severity:** Medium.

---

### 5. File: [app/Http/Controllers/Settings/NotificationSettingController.php](app/Http/Controllers/Settings/NotificationSettingController.php#L1-L60)
- **Issue:** SMTP password is stored directly via `SystemSetting::set('mail_password', ...)` without encryption.
- **Severity:** High (sensitive credential at rest).

---

### 6. File: [app/Http/Controllers/Settings/TicketRulesController.php](app/Http/Controllers/Settings/TicketRulesController.php#L1-L60)
- **Issue:** No authorization checks in methods.
- **Severity:** Medium.

---

### 7. File: [resources/views/settings/ticket-rules.blade.php](resources/views/settings/ticket-rules.blade.php)
- **Issue:** No XSS or CSRF issues found (uses `@csrf` and Blade escaping).
- **Note:** Inputs for ignored rules and dedup window are not sanitized server-side (rely on validation).

---

### 8. File: [routes/web.php](routes/web.php#L61-L180)
- **Issue:** Settings routes are protected by `auth` and `role:SOC_ADMIN` middleware. If role assignments are misconfigured, privilege escalation is possible.
- **Severity:** Medium (configuration risk).

---

### 9. File: [app/Http/Controllers/Settings/Integrations/WazuhSourceController.php](app/Http/Controllers/Settings/Integrations/WazuhSourceController.php#L1-L60)
- **Issue:** No explicit authorization checks in controller methods.
- **Severity:** Medium.

---

### 10. General
- **Issue:** No rate limiting or brute-force protection on settings update endpoints.
- **Severity:** Low-Medium (depends on deployment context).

---

**Summary:**
- Most settings controllers rely on route middleware for authorization, but lack method-level checks and audit logging.
- Sensitive values (e.g., SMTP password) are stored unencrypted.
- File uploads do not sanitize filenames.
- No type casting or sanitization in `SystemSetting`.
- No brute-force or rate limiting on settings endpoints.

---

**Recommended Next Steps:**
1. Add type casting and sanitization to `SystemSetting`.
2. Sanitize uploaded filenames in `AlarmSettingsController`.
3. Encrypt sensitive settings (e.g., SMTP password).
4. Add method-level authorization and audit logging to all settings controllers.
5. Review and enforce strong password policies.
6. Consider rate limiting for settings update endpoints.

---

*End of report. Please address each issue step-by-step and commit after each fix for traceability.*
