# --- CONFIGURATION ---
$phpPath       = "C:\php\php-cgi.exe"                           
$nginxDir      = "C:\nginx"                                     
$serverPort    = 80                                             
$projectRoot   = "C:\Users\Ricky\Documents\GitHub"              

# --- KILL OLD PROCESSES ---
Write-Host "Cleaning up Nginx and PHP..." -ForegroundColor Cyan
Get-Process nginx -ErrorAction SilentlyContinue | Stop-Process -Force
Get-Process php-cgi -ErrorAction SilentlyContinue | Stop-Process -Force
taskkill /F /IM nginx.exe /T 2>$null
taskkill /F /IM php-cgi.exe /T 2>$null

# --- START PHP ---
Write-Host "Starting PHP..." -ForegroundColor Green
$env:PHP_FCGI_CHILDREN = 8
Start-Process $phpPath -ArgumentList "-b 127.0.0.1:9000" -WindowStyle Hidden

# --- START NGINX ---
Write-Host "Starting Nginx..." -ForegroundColor Green
Set-Location $nginxDir
Start-Process ".\nginx.exe"

# --- SMART IP DETECTION ---
# This looks for your Wi-Fi/Ethernet and ignores the others you listed
$lanIP = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object {
    $_.InterfaceAlias -notmatch "Loopback|vEthernet|VirtualBox|VMware|Connection\*" -and 
    $_.IPAddress -notlike "169.254.*" -and
    $_.IPAddress -notlike "127.*"
} | Select-Object -First 1 -ExpandProperty IPAddress)

if (-not $lanIP) { $lanIP = "localhost" }

# --- DISPLAY URLS ---
Write-Host "`n====================================================" -ForegroundColor White -BackgroundColor Blue
Write-Host " SERVER IS LIVE AT $lanIP " -ForegroundColor White -BackgroundColor Blue
Write-Host "====================================================`n"

$projects = Get-ChildItem $projectRoot -Directory
foreach ($proj in $projects) {
    Write-Host "[>] http://$lanIP/$($proj.Name)" -ForegroundColor White
}

Write-Host "`n--- Tailing Error Log (Press Ctrl+C to stop script) ---" -ForegroundColor Gray
Get-Content "$nginxDir\logs\error.log" -Wait -Tail 5