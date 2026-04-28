# Wazuh API Test Script for Windows PowerShell
# Usage: .\test_wazuh_api.ps1

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "  Wazuh API Connection Test" -ForegroundColor Cyan
Write-Host "========================================`n" -ForegroundColor Cyan

# Configuration
$WazuhUrl = "https://10.24.66.2:55000"
$Username = "ariba_SOC"
$Password = "Ariba@#$SOC_1025"

# Disable SSL verification (for testing only!)
add-type @"
    using System.Net;
    using System.Security.Cryptography.X509Certificates;
    public class TrustAllCertsPolicy : ICertificatePolicy {
        public bool CheckValidationResult(
            ServicePoint srvPoint, X509Certificate certificate,
            WebRequest request, int certificateProblem) {
            return true;
        }
    }
"@
[System.Net.ServicePointManager]::CertificatePolicy = New-Object TrustAllCertsPolicy
[System.Net.ServicePointManager]::SecurityProtocol = [System.Net.SecurityProtocolType]::Tls12

# Test 1: Authentication
Write-Host "TEST 1: Authentication" -ForegroundColor Yellow
Write-Host "Connecting to: $WazuhUrl" -ForegroundColor Gray

try {
    $base64Auth = [Convert]::ToBase64String([Text.Encoding]::ASCII.GetBytes("${Username}:${Password}"))
    $headers = @{
        Authorization = "Basic $base64Auth"
    }
    
    $authUrl = "$WazuhUrl/security/user/authenticate?raw=true"
    $token = Invoke-RestMethod -Uri $authUrl -Method Get -Headers $headers
    
    Write-Host "[OK] Authentication successful!" -ForegroundColor Green
    Write-Host "Token (first 50 chars): $($token.Substring(0, [Math]::Min(50, $token.Length)))..." -ForegroundColor Gray
    Write-Host ""
} catch {
    Write-Host "[ERROR] Authentication failed!" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
    exit 1
}

# Test 2: Manager Information
Write-Host "TEST 2: Manager Information" -ForegroundColor Yellow

try {
    $headers = @{
        Authorization = "Bearer $token"
    }
    
    $response = Invoke-RestMethod -Uri "$WazuhUrl/manager/info" -Method Get -Headers $headers
    $managerInfo = $response.data.affected_items[0]
    
    Write-Host "[OK] Manager info retrieved!" -ForegroundColor Green
    Write-Host "  Version: $($managerInfo.version)" -ForegroundColor Gray
    Write-Host "  Type: $($managerInfo.type)" -ForegroundColor Gray
    Write-Host "  Installation Date: $($managerInfo.installation_date)" -ForegroundColor Gray
    Write-Host ""
} catch {
    Write-Host "[ERROR] Failed to get manager info" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
}

# Test 3: List Agents
Write-Host "TEST 3: List Agents" -ForegroundColor Yellow

try {
    $response = Invoke-RestMethod -Uri "$WazuhUrl/agents?limit=10" -Method Get -Headers $headers
    $agents = $response.data.affected_items
    $totalAgents = $response.data.total_affected_items
    
    Write-Host "[OK] Agents retrieved!" -ForegroundColor Green
    Write-Host "Total Agents: $totalAgents" -ForegroundColor Gray
    Write-Host ""
    
    # Display agents in table format
    $agents | Format-Table -Property @{
        Label = "ID"; Expression = {$_.id}
    }, @{
        Label = "Name"; Expression = {$_.name}
    }, @{
        Label = "IP"; Expression = {$_.ip}
    }, @{
        Label = "Status"; Expression = {$_.status}
    }, @{
        Label = "OS"; Expression = {"$($_.os.name) $($_.os.version)"}
    } -AutoSize
    
    # Status summary
    Write-Host "Status Summary:" -ForegroundColor Gray
    $statusGroups = $agents | Group-Object -Property status
    foreach ($group in $statusGroups) {
        Write-Host "  $($group.Name): $($group.Count)" -ForegroundColor Gray
    }
    Write-Host ""
} catch {
    Write-Host "[ERROR] Failed to get agents" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
}

# Test 4: Manager Status
Write-Host "TEST 4: Manager Status" -ForegroundColor Yellow

try {
    $response = Invoke-RestMethod -Uri "$WazuhUrl/manager/status" -Method Get -Headers $headers
    $status = $response.data.affected_items[0]
    
    Write-Host "[OK] Manager status retrieved!" -ForegroundColor Green
    
    foreach ($daemon in $status.PSObject.Properties) {
        $icon = if ($daemon.Value -eq "running") { "[OK]" } else { "[!!]" }
        $color = if ($daemon.Value -eq "running") { "Green" } else { "Red" }
        Write-Host "  $icon $($daemon.Name): $($daemon.Value)" -ForegroundColor $color
    }
    Write-Host ""
} catch {
    Write-Host "[ERROR] Failed to get manager status" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
}

# Summary
Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "  Test Summary" -ForegroundColor Cyan
Write-Host "========================================`n" -ForegroundColor Cyan

Write-Host "[OK] All tests completed!" -ForegroundColor Green
Write-Host ""
Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "  1. Update .env file with Wazuh credentials" -ForegroundColor Gray
Write-Host "  2. Run: php artisan migrate" -ForegroundColor Gray
Write-Host "  3. Run: php artisan wazuh:sync-agents" -ForegroundColor Gray
Write-Host "  4. Check: php artisan tinker" -ForegroundColor Gray
Write-Host ""
Write-Host "Documentation:" -ForegroundColor Yellow
Write-Host "  - Setup Guide: docx\wazuh_api_setup.md" -ForegroundColor Gray
Write-Host "  - Testing Guide: docx\wazuh_setup_guide.md" -ForegroundColor Gray
Write-Host ""
