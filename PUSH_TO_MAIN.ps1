param(
    [Parameter(Mandatory = $true)]
    [string]$RepositoryPath
)

$ErrorActionPreference = 'Stop'
$RepositoryPath = (Resolve-Path $RepositoryPath).Path
$LaravelPath = Join-Path $RepositoryPath 'temp-laravel'
$PatchRoot = $PSScriptRoot

function Invoke-Git {
    param([string[]]$GitArguments)
    & git -C $RepositoryPath @GitArguments
    if ($LASTEXITCODE -ne 0) { throw "Git command failed: git $($GitArguments -join ' ')" }
}

if (-not (Test-Path (Join-Path $RepositoryPath '.git'))) {
    throw 'RepositoryPath must be the cloned GitHub repository root (it must contain .git).'
}
if (-not (Test-Path (Join-Path $LaravelPath 'artisan'))) {
    throw 'Could not find temp-laravel/artisan. Clone the repository root, not the Laravel subfolder.'
}

$dirty = & git -C $RepositoryPath status --porcelain
if ($LASTEXITCODE -ne 0) { throw 'Could not read Git status.' }
if ($dirty) {
    throw 'Your clone has local changes. Commit or back them up first; this script will not overwrite them.'
}

Write-Host 'Updating local main from GitHub...' -ForegroundColor Cyan
Invoke-Git -GitArguments @('fetch', 'origin')
Invoke-Git -GitArguments @('switch', 'main')
Invoke-Git -GitArguments @('pull', '--ff-only', 'origin', 'main')

Write-Host 'Applying Robayet UI and API files into temp-laravel...' -ForegroundColor Cyan
foreach ($folder in @('app', 'public', 'resources', 'routes')) {
    $source = Join-Path $PatchRoot $folder
    $destination = Join-Path $LaravelPath $folder
    if (Test-Path $source) {
        New-Item -ItemType Directory -Path $destination -Force | Out-Null
        Copy-Item -Path (Join-Path $source '*') -Destination $destination -Recurse -Force
    }
}

$migrationSource = Join-Path $PatchRoot 'database/migrations/2026_11_12_000001_add_robayet_display_fields.php'
$migrationDestination = Join-Path $LaravelPath 'database/migrations/2026_11_12_000001_add_robayet_display_fields.php'
Copy-Item $migrationSource $migrationDestination -Force

# Syntax-check all changed PHP source before committing.
$phpFiles = Get-ChildItem -Path (Join-Path $PatchRoot 'app'), (Join-Path $PatchRoot 'routes'), (Join-Path $PatchRoot 'database/migrations') -Recurse -Filter '*.php'
foreach ($file in $phpFiles) {
    & php -l $file.FullName
    if ($LASTEXITCODE -ne 0) { throw "PHP syntax check failed: $($file.FullName)" }
}

# Check route registration if dependencies are already installed. No migration or seeding is run.
if (Test-Path (Join-Path $LaravelPath 'vendor/autoload.php')) {
    & php (Join-Path $LaravelPath 'artisan') route:list --except-vendor
    if ($LASTEXITCODE -ne 0) { throw 'Laravel route:list failed; no commit was created.' }
} else {
    Write-Warning 'vendor dependencies not found; skipped artisan route:list. No Composer install was run.'
}

Invoke-Git -GitArguments @('add', '--', 'temp-laravel/app', 'temp-laravel/public', 'temp-laravel/resources', 'temp-laravel/routes', 'temp-laravel/database/migrations/2026_11_12_000001_add_robayet_display_fields.php')
$staged = & git -C $RepositoryPath diff --cached --stat
if ($LASTEXITCODE -ne 0) { throw 'Could not inspect staged changes.' }
if (-not $staged) { Write-Host 'No changes to push.' -ForegroundColor Yellow; exit 0 }
$staged | Write-Host

Invoke-Git -GitArguments @('commit', '-m', 'Update Robayet Module 1 UI and API')
Invoke-Git -GitArguments @('push', 'origin', 'main')

Write-Host ''
Write-Host 'Push to main completed.' -ForegroundColor Green
Write-Host 'The Jubayer_Siam_Module1_Complete folder and other teammate files were not modified.' -ForegroundColor Green
Write-Host 'Database migration was added but NOT executed. Back up your database, then run php artisan migrate when ready.' -ForegroundColor Yellow
