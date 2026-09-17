# Pre-release safety net: lint every PHP file in this plugin.
# Usage: .\lint.ps1
#
# Skips vendor/ (Freemius SDK) and dot-directories so only our own code is
# checked. Exits non-zero when any file fails, so it can be wired into CI or a
# release script to stop a syntax error from shipping a fatal to customers.

$ErrorActionPreference = 'SilentlyContinue'

$root = Split-Path -Parent $MyInvocation.MyCommand.Path

$files = Get-ChildItem -Path $root -Recurse -Include *.php -File |
    Where-Object {
        $_.FullName -notmatch '\\vendor\\' -and
        $_.FullName -notmatch '\\.agents\\' -and
        $_.FullName -notmatch '\\.claude\\' -and
        $_.FullName -notmatch '\\node_modules\\'
    }

$failed = 0

foreach ($f in $files) {
    $out   = & php -l $f.FullName 2>&1
    $text  = ($out | Out-String).Trim()

    if ($text -notmatch 'No syntax errors detected') {
        $failed++
        Write-Host "FAIL: $($f.FullName)" -ForegroundColor Red
        Write-Host $text -ForegroundColor Red
    }
}

Write-Host ""

if ($failed -eq 0) {
    Write-Host "PASS: $($files.Count) PHP files checked, 0 errors." -ForegroundColor Green
    exit 0
}

Write-Host "FAIL: $failed file(s) have syntax errors. Fix before release." -ForegroundColor Red
exit 1
