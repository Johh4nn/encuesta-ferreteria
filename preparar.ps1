$ErrorActionPreference = "Stop"

docker compose up --build -d

Push-Location frontend
try {
    npm.cmd install
    npm.cmd run dev -- --host 0.0.0.0
}
finally {
    Pop-Location
}

Write-Host "Servicios disponibles:"
Write-Host "  Backend: http://localhost:8000"
Write-Host "  Frontend: http://localhost:5173"
