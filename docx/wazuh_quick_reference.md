# Wazuh API Quick Reference

## 🚀 Quick Test Commands

### Test with PHP Script
```bash
php test_wazuh_api.php
```

### Test with PowerShell
```powershell
.\test_wazuh_api.ps1
```

### Test with cURL
```bash
# Get Token
curl -k -u "ariba_SOC:Ariba@#$SOC_1025" "https://10.24.66.2:55000/security/user/authenticate?raw=true"

# Save token to variable (PowerShell)
$TOKEN = curl.exe -k -u "ariba_SOC:Ariba@#$SOC_1025" "https://10.24.66.2:55000/security/user/authenticate?raw=true"

# Get Manager Info
curl -k -H "Authorization: Bearer $TOKEN" "https://10.24.66.2:55000/manager/info"

# List Agents
curl -k -H "Authorization: Bearer $TOKEN" "https://10.24.66.2:55000/agents?limit=10"
```

---

## 📋 Common API Endpoints

### Authentication
```
GET /security/user/authenticate?raw=true
```

### Manager
```
GET /manager/info              # Manager information
GET /manager/status            # Daemon status
GET /manager/configuration     # Configuration
GET /manager/logs              # Logs
```

### Agents
```
GET /agents                    # List all agents
GET /agents/{id}               # Get specific agent
GET /agents/summary/status     # Status summary
GET /agents/summary/os         # OS summary
```

### Rules
```
GET /rules                     # List all rules
GET /rules?level=10            # Rules with level >= 10
GET /rules/{id}                # Specific rule
```

---

## 🔧 Query Parameters

### Pagination
```
?limit=10&offset=0
```

### Filtering
```
?status=active
?os.name=Ubuntu
?group=webservers
```

### Sorting
```
?sort=name          # Ascending
?sort=-name         # Descending
```

### Field Selection
```
?select=id,name,ip,status
```

### Search
```
?search=server-01
```

---

## 💻 Laravel Examples

### Get Wazuh Client
```php
$client = app(\App\Services\WazuhClient::class);
```

### Get Token
```php
$token = $client->token();
```

### Check Health
```php
$healthy = $client->isHealthy();
```

### Get Agents
```php
$agents = $client->agents(['limit' => 10]);
```

### Get Specific Agent
```php
$agent = $client->agent('001');
```

### Get Manager Info
```php
$info = $client->managerInfo();
```

---

## 🐛 Troubleshooting

### SSL Error
```env
WAZUH_VERIFY_TLS=false
```

### Authentication Failed
- Check credentials in `.env`
- Verify user exists in Wazuh
- Check user permissions

### Connection Timeout
- Check Wazuh server is running
- Verify firewall allows port 55000
- Test connectivity: `ping 10.24.66.2`

### Token Expired
```php
$client->clearTokenCache();
$token = $client->token();
```

---

## 📊 Response Format

All responses follow this structure:

```json
{
  "data": {
    "affected_items": [...],
    "total_affected_items": 10,
    "failed_items": []
  },
  "message": "Success",
  "error": 0
}
```

---

## ✅ Setup Checklist

- [ ] Test API connection with `test_wazuh_api.php`
- [ ] Update `.env` with credentials
- [ ] Run `php artisan migrate`
- [ ] Run `php artisan wazuh:sync-agents`
- [ ] Verify agents in database
- [ ] Test Laravel WazuhClient
- [ ] Configure scheduler

---

## 📖 Full Documentation

- **Setup Guide**: `docx/wazuh_api_setup.md`
- **Testing Guide**: `docx/wazuh_setup_guide.md`
- **Implementation Plan**: See artifacts
- **Official Docs**: https://documentation.wazuh.com/current/user-manual/api/reference.html
