Param(
  [string]$Root = "reporte\pdf\_tcpdf_5.0.002",
  [string]$Glob = "*.php"
)

$files = Get-ChildItem -Path $Root -Recurse -Filter $Glob

$obr = [char]123
$cbr = [char]125
$dol = [char]36

# Build a regex that matches legacy PHP array/string offset access like $var{expr}
# Captures a variable/expression on the left, and any expression inside braces that doesn't contain a closing brace or newline
$pattern = '(\\' + $dol + '[A-Za-z_][A-Za-z0-9_\x80-\xff\>\-\>\.\[\]"\' + "'" + '\\$]*?)' + $obr + '([^' + $cbr + '\r\n]+)' + $cbr
$repl = '$1[$2]'

$changed = @()
foreach ($f in $files) {
  $path = $f.FullName
  $txt = Get-Content -Raw -Path $path
  $new = [System.Text.RegularExpressions.Regex]::Replace($txt, $pattern, $repl)
  if ($new -ne $txt) {
    try {
      Copy-Item -Path $path -Destination ($path + ".bak") -Force
      Set-Content -Path $path -Value $new -Encoding UTF8
      $changed += $path
    } catch {
      Write-Warning ("Failed to patch: " + $path + " - " + $_.Exception.Message)
    }
  }
}

Write-Output ("Patched files: " + $changed.Count)
$changed | ForEach-Object { Write-Output $_ }

