$response = Invoke-WebRequest -Uri "http://localhost:8000/api/v1/content/list-with-access?page=1&limit=10" -UseBasicParsing
Write-Host "Status: $($response.StatusCode)"
Write-Host "Content: $($response.Content)"
