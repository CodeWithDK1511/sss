param(
  [string]$LogDir = "$PSScriptRoot",
  [int]$RetainDays = 14,
  [long]$CapFolderBytes = 100MB
)

if (-not (Test-Path -LiteralPath $LogDir)) {
  Write-Host "LogDir not found: $LogDir"
  exit 1
}

# Remove files older than RetainDays
Get-ChildItem -LiteralPath $LogDir -Filter "app-*.log*" -File -ErrorAction SilentlyContinue |
  Where-Object { $_.LastWriteTime -lt (Get-Date).AddDays(-$RetainDays) } |
  Remove-Item -Force -ErrorAction SilentlyContinue

# Cap total folder size
$files = Get-ChildItem -LiteralPath $LogDir -Filter "app-*.log*" -File -ErrorAction SilentlyContinue |
         Sort-Object LastWriteTime
$total = ($files | Measure-Object Length -Sum).Sum
foreach ($f in $files) {
  if ($total -le $CapFolderBytes) { break }
  $len = $f.Length
  Remove-Item -LiteralPath $f.FullName -Force -ErrorAction SilentlyContinue
  $total -= $len
}

Write-Host "Cleanup complete. Current size: $total bytes"
