$path = "c:\laragon\example-app\resources\views\frontened\section\course-details.blade.php"
$content = Get-Content $path
$headerEnd = 584
$footerStart = 1582
$footerEnd = 1723
$scriptStart = 1830

$part1 = "@extends('frontened.master')`n@section('content')"
$part2 = $content[$headerEnd..($footerStart-1)] -join "`n"
$part3 = $content[($footerEnd+1)..($scriptStart-1)] -join "`n"
$part4 = "@endsection"

$final = "$part1`n$part2`n$part3`n$part4"
[System.IO.File]::WriteAllText($path, $final)
