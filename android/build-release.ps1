param(
    [string]$JdkPath = 'D:\Android\jdk-17',
    [string]$SdkPath = 'D:\Android\Sdk',
    [string]$GradleUserHome = 'D:\Android\.gradle',
    [string]$CredentialsFile = 'C:\Users\Den\Desktop\PHPproject\tmarket-android-signing\keystore-credentials.txt',
    [string]$Bubblewrap = 'C:\Users\Den\AppData\Roaming\npm\bubblewrap.cmd'
)

$ErrorActionPreference = 'Stop'
$androidDir = Split-Path -Parent $MyInvocation.MyCommand.Path

if (-not (Test-Path $JdkPath)) { throw "JDK 17 не найден: $JdkPath" }
if (-not (Test-Path $SdkPath)) { throw "Android SDK не найден: $SdkPath" }
if (-not (Test-Path $CredentialsFile)) { throw "Файл с паролями keystore не найден: $CredentialsFile" }
if (-not (Test-Path $Bubblewrap)) { throw "Bubblewrap CLI не найден: $Bubblewrap" }

$cred = Get-Content -Raw -Encoding UTF8 $CredentialsFile
$match = [regex]::Match($cred, 'Store pw:\s*(\S+)')
if (-not $match.Success) { throw 'Не удалось прочитать пароль keystore из файла credentials.' }
$pw = $match.Groups[1].Value

$env:JAVA_HOME = $JdkPath
$env:ANDROID_HOME = $SdkPath
$env:ANDROID_SDK_ROOT = $SdkPath
$env:GRADLE_USER_HOME = $GradleUserHome
$env:BUBBLEWRAP_KEYSTORE_PASSWORD = $pw
$env:BUBBLEWRAP_KEY_PASSWORD = $pw
$env:Path = (Join-Path $JdkPath 'bin') + ';' + $env:Path

$env:NODE_NO_WARNINGS = '1'

Push-Location $androidDir
try {
    & $Bubblewrap build
    if ($LASTEXITCODE -ne 0) { throw "bubblewrap build завершился с ошибкой (код $LASTEXITCODE)" }
}
finally {
    Pop-Location
}

$apk = Join-Path $androidDir 'app-release-signed.apk'
$aab = Join-Path $androidDir 'app-release-bundle.aab'
if ((Test-Path $apk) -and (Test-Path $aab)) {
    Write-Host "Готово:"
    Write-Host "  $apk"
    Write-Host "  $aab"
    $apksigner = Join-Path $SdkPath 'build-tools\36.1.0\apksigner.bat'
    if (Test-Path $apksigner) {
        & $apksigner verify --verbose --print-certs $apk | Select-String 'Verifies|SHA-256 digest'
    }
}
else {
    throw 'Сборка не создала ожидаемые APK/AAB.'
}
