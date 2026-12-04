try {
    $word = [System.Runtime.InteropServices.Marshal]::GetActiveObject('Word.Application')
    foreach ($d in $word.Documents) {
        Write-Output ($d.Name + ' | ' + $d.FullName)
    }
} catch {
    Write-Output $_.Exception.Message
}
