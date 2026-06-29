# Skrypt PowerShell do budowy paczki instalacyjnej (pkg_canonicalurls.zip)
$packageName = "pkg_canonicalurls.zip"

# Usuń starą paczkę i folder packages jeśli istnieją
if (Test-Path $packageName) { Remove-Item $packageName -Force }
if (Test-Path "packages") { Remove-Item "packages" -Recurse -Force }

New-Item -ItemType Directory -Force -Path "packages"

# Zip the component
Compress-Archive -Path "com_canonicalurlsfromsitemap\*" -DestinationPath "packages\com_canonicalurlsfromsitemap.zip" -Force

# Zip the plugin
Compress-Archive -Path "plg_system_canonicalurls\*" -DestinationPath "packages\plg_system_canonicalurls.zip" -Force

# Utwórz plik ZIP głownej paczki z plikiem manifestu oraz folderem packages
Compress-Archive -Path "pkg_canonicalurls.xml", "packages" -DestinationPath $packageName -Force

Write-Host "Paczka instalacyjna $packageName zostala pomyslnie utworzona!" -ForegroundColor Green
