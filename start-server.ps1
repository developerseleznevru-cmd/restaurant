$ErrorActionPreference = 'SilentlyContinue'

$project = 'C:\Laravel_projects\Restaurant\restaurant'
$php = 'C:\php\php.exe'
$serverPort = 8080

function Test-Port([int]$Port) {
    try {
        $client = New-Object System.Net.Sockets.TcpClient
        $client.Connect('127.0.0.1', $Port)
        $client.Close()
        return $true
    } catch {
        return $false
    }
}

for ($i = 0; $i -lt 60; $i++) {
    if (Test-Port 3306) { break }
    Start-Sleep -Seconds 5
}

if (Test-Port $serverPort) { exit }

Start-Process -FilePath $php -ArgumentList 'artisan serve --host=127.0.0.1 --port=8080' -WorkingDirectory $project -WindowStyle Hidden
