$ErrorActionPreference = 'Continue'
$repo = (Get-Location).Path
$base = 'C:\Users\ramab\OneDrive\Desktop\BSC IT'
$missing = New-Object System.Collections.Generic.List[string]

function Copy-FileToRepo([string]$source, [string]$relativeDestination) {
    $destination = Join-Path $repo $relativeDestination
    New-Item -ItemType Directory -Force -Path (Split-Path $destination) | Out-Null
    if (Test-Path -LiteralPath $source -PathType Leaf) {
        Copy-Item -LiteralPath $source -Destination $destination -Force
        Write-Host "COPIED  $source -> $relativeDestination" -ForegroundColor Green
    } else {
        $missing.Add($source)
        Write-Host "MISSING $source" -ForegroundColor Yellow
    }
}

function Copy-FolderContents([string]$sourceFolder, [string]$relativeDestination) {
    $destination = Join-Path $repo $relativeDestination
    New-Item -ItemType Directory -Force -Path $destination | Out-Null
    if (Test-Path -LiteralPath $sourceFolder -PathType Container) {
        Get-ChildItem -LiteralPath $sourceFolder -Force | Copy-Item -Destination $destination -Recurse -Force
        Write-Host "COPIED folder contents: $sourceFolder -> $relativeDestination" -ForegroundColor Green
    } else {
        $missing.Add($sourceFolder)
        Write-Host "MISSING folder $sourceFolder" -ForegroundColor Yellow
    }
}

# 1st Year Content - Semester 2
$dest = '1st Year Content\Semester 2\Programming'
Copy-FileToRepo (Join-Path $base 'Assignments\Programming\sem 2\Students.py') "$dest\Students.py"
Copy-FileToRepo (Join-Path $base 'Assignments\Programming\sem 2\Question 3.py') "$dest\Question 3.py"
Copy-FileToRepo (Join-Path $base 'Assignments\Programming\sem 2\402307388_PRO512_Assignment2.pdf') "$dest\402307388_PRO512_Assignment2.pdf"

$dest = '1st Year Content\Semester 2\WebTech'
foreach ($file in @('Question 1.html','Question 2.html','Question 3.html','402307388_WBT512_Assignment.pdf')) {
    Copy-FileToRepo (Join-Path $base "Assignments\WebTech\sem 2\$file") "$dest\$file"
}

# 2nd Year Content - Semester 1 C++ assignment
Copy-FileToRepo (Join-Path $base '2nd year\Sem 1\C++\Assignment\402307388_2025S1PRO621A_Assignment1.pdf') '2nd Year Content\Semester 1\C++\402307388_2025S1PRO621A_Assignment1.pdf'
# PHP practice folder was supplied without a semester, so it is kept separately under Additional Practice.
Copy-FolderContents 'C:\xampp\htdocs\practice\Own exercises\Assignment' '2nd Year Content\Additional Practice\PHP'
Copy-FolderContents 'C:\xampp\htdocs\C++ practice\exercises' '2nd Year Content\Semester 1\C++\Exercises'

# 2nd Year Content - Semester 2
Copy-FileToRepo (Join-Path $base '2nd year\Sem 2\Internet programming 622\Assignment\Question 1&2.zip') '2nd Year Content\Semester 2\PHP Internet Programming\Question 1&2.zip'

# 3rd Year Content - Semester 1
Copy-FileToRepo (Join-Path $base '3rd year\Programming 731\402307388_2026S1PRO731_Assignment.zip') '3rd Year Content\Semester 1\Java\402307388_2026S1PRO731_Assignment.zip'
Copy-FileToRepo (Join-Path $base '3rd year\Programming 741\402307388_2026PRO741_Assigment.zip') '3rd Year Content\Semester 1\C#\402307388_2026PRO741_Assigment.zip'

# 3rd Year Content - Semester 2
Copy-FileToRepo (Join-Path $base '3rd year\Sem 2\Mobile App Development\402307388_Ramabu_MobileAppDev700_Assignment.zip') '3rd Year Content\Semester 2\Mobile App Development\402307388_Ramabu_MobileAppDev700_Assignment.zip'
Copy-FileToRepo (Join-Path $base '3rd year\Sem 2\Programming 732\402307388_PRO732_Assigment_HealthFirst.zip') '3rd Year Content\Semester 2\Java\402307388_PRO732_Assigment_HealthFirst.zip'
# C# Programming 742 is already in the repository; do not duplicate it.

Write-Host ''
if ($missing.Count -gt 0) {
    Write-Host "Finished with $($missing.Count) missing source path(s). Check the paths above." -ForegroundColor Yellow
} else {
    Write-Host 'All requested source items were copied.' -ForegroundColor Green
}
Write-Host 'Review the year/semester folders, then commit the changes in GitHub Desktop.'
