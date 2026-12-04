$src1 = "$env:LOCALAPPDATA\Temp\BYF9C4.tmp"
$dst1 = "C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\test_BYF9C4.tmp"
$src2 = "$env:LOCALAPPDATA\Temp\BYF9C5.tmp"
$dst2 = "C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\test_BYF9C5.tmp"

function Copy-LockedFile($source, $destination) {
    try {
        $inStream = New-Object System.IO.FileStream($source, [System.IO.FileMode]::Open, [System.IO.FileAccess]::Read, [System.IO.FileShare]'ReadWrite, Delete')
        $outStream = New-Object System.IO.FileStream($destination, [System.IO.FileMode]::Create, [System.IO.FileAccess]::Write, [System.IO.FileShare]::None)
        $inStream.CopyTo($outStream)
        $inStream.Close()
        $outStream.Close()
        Write-Output "Copied $source -> $destination ($(Get-Item $destination).Length bytes)"
    } catch {
        Write-Output "Error copying $source : $_"
    }
}

Copy-LockedFile $src1 $dst1
Copy-LockedFile $src2 $dst2
