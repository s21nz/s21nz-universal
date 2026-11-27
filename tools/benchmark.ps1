<#
  S21NZ Universal — server-side benchmark (PHP time, peak memory, DB queries,
  HTML size, asset requests) for a list of URLs.

  Requirements on the STAGING site (never production):
    - wp-config.php:  define( 'S21NZ_METRICS', true );
    - Page caching OFF (otherwise PHP does not run and numbers are meaningless).
    - Same server, same plugins, same content for every theme you compare.

  The metric comment is printed by S21NZ Universal only. To compare with other themes,
  use Query Monitor or the server timing columns instead
  (see the project benchmark notes) — this script then still measures TTFB, HTML size
  and the number of CSS/JS files for every theme.

  Usage:
    .\benchmark.ps1 -Urls https://staging.example.org/,https://staging.example.org/sample-page/ -Runs 10 -Label "s21nz+elementor"
#>
param(
	[Parameter(Mandatory = $true)][string[]]$Urls,
	[int]$Runs = 10,
	[string]$Label = 'run',
	[string]$OutCsv = "benchmark-$(Get-Date -Format yyyyMMdd-HHmmss).csv"
)

$rows = @()
foreach ($url in $Urls) {
	# One warm-up request (opcache / object cache), not recorded.
	try { Invoke-WebRequest -Uri $url -UseBasicParsing -Headers @{ 'Cache-Control' = 'no-cache' } | Out-Null } catch {}

	for ($i = 1; $i -le $Runs; $i++) {
		$sw = [System.Diagnostics.Stopwatch]::StartNew()
		$r = Invoke-WebRequest -Uri ($url + ($(if ($url.Contains('?')) { '&' } else { '?' })) + "nocache=$([guid]::NewGuid().ToString('N'))") -UseBasicParsing -Headers @{ 'Cache-Control' = 'no-cache' }
		$sw.Stop()
		$html = $r.Content
		$m = [regex]::Match($html, 's21nz-metrics time_ms=([\d.]+) peak_mem_kb=(\d+) queries=(\d+)')
		$css = ([regex]::Matches($html, '<link[^>]+rel=[''"]stylesheet[''"]')).Count
		$js = ([regex]::Matches($html, '<script[^>]+src=')).Count
		$rows += [pscustomobject]@{
			label       = $Label
			url         = $url
			run         = $i
			total_ms    = $sw.ElapsedMilliseconds
			php_ms      = $(if ($m.Success) { [double]$m.Groups[1].Value } else { $null })
			peak_mem_kb = $(if ($m.Success) { [int]$m.Groups[2].Value } else { $null })
			queries     = $(if ($m.Success) { [int]$m.Groups[3].Value } else { $null })
			html_bytes  = $html.Length
			css_files   = $css
			js_files    = $js
		}
	}
}

$rows | Export-Csv -NoTypeInformation -Path $OutCsv
$rows | Group-Object url | ForEach-Object {
	$g = $_.Group
	[pscustomobject]@{
		url          = $_.Name
		median_total = ($g.total_ms | Sort-Object)[[int]($g.Count / 2)]
		median_php   = ($g.php_ms | Where-Object { $_ } | Sort-Object)[[int]($g.Count / 2)]
		peak_mem_kb  = ($g.peak_mem_kb | Measure-Object -Maximum).Maximum
		queries      = ($g.queries | Measure-Object -Maximum).Maximum
		css_files    = $g[0].css_files
		js_files     = $g[0].js_files
	}
} | Format-Table -AutoSize
Write-Host "Raw results: $OutCsv"
