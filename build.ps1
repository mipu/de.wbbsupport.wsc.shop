# Build WoltLab package archive for de.wbbsupport.wsc.shop
$ErrorActionPreference = "Stop"
$root = $PSScriptRoot
$version = "1.4.20"
$packageName = "de.wbbsupport.wsc.shop"
$outputFile = Join-Path $root "$packageName`_$version.tar.gz"

Push-Location $root

Write-Host "Creating files.tar..."
if (Test-Path "files.tar") { Remove-Item "files.tar" }
tar -cf files.tar -C files .

Write-Host "Creating templates.tar..."
if (Test-Path "templates.tar") { Remove-Item "templates.tar" }
tar -cf templates.tar -C templates .

Write-Host "Creating acptemplates.tar..."
if (Test-Path "acptemplates.tar") { Remove-Item "acptemplates.tar" }
tar -cf acptemplates.tar -C acptemplates .

Write-Host "Creating package archive..."
if (Test-Path $outputFile) { Remove-Item $outputFile }

$items = @(
    "package.xml",
    "page.xml",
    "menuItem.xml",
    "acpMenu.xml",
    "userGroupOption.xml",
    "option.xml",
    "cronjob.xml",
    "eventListener.xml",
    "objectType.xml",
    "box.xml",
    "files.tar",
    "templates.tar",
    "acptemplates.tar",
    "language"
)

tar -czf $outputFile @items

Remove-Item files.tar, templates.tar, acptemplates.tar -ErrorAction SilentlyContinue

Write-Host "Done: $outputFile"
Pop-Location
