# Jalankan PowerShell "Run as administrator"
# Izinkan inbound untuk Apache HTTP (80), alternatif XAMPP (8080), dan Vite dev (5173)

$rules = @(
    @{ Name = "XAMPP Apache HTTP 80"; Port = 80 },
    @{ Name = "XAMPP Apache Alt 8080"; Port = 8080 },
    @{ Name = "Vite Laravel dev 5173"; Port = 5173 }
)

foreach ($r in $rules) {
    $existing = Get-NetFirewallRule -DisplayName $r.Name -ErrorAction SilentlyContinue
    if ($existing) {
        Write-Host "Sudah ada: $($r.Name)" -ForegroundColor Yellow
        continue
    }
    New-NetFirewallRule -DisplayName $r.Name -Direction Inbound -Protocol TCP -LocalPort $r.Port -Action Allow | Out-Null
    Write-Host "Ditambahkan: $($r.Name) (TCP $($r.Port))" -ForegroundColor Green
}

Write-Host "`nSelesai. Restart Apache di XAMPP bila perlu." -ForegroundColor Cyan
