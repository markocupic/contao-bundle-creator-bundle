:: Run easy-coding-standard (ecs) via this batch file inside your IDE e.g. PhpStorm (Windows only)
:: Install inside PhpStorm the  "Batch Script Support" plugin
:: Uses tools/ecs/vendor if installed, otherwise the ecs binary of the Contao project (vendor/bin/ecs)

@echo off
:: Change to the bundle directory
cd /d "%~dp0..\..\.."

if exist "tools\ecs\vendor\bin\ecs" (
    php tools\ecs\vendor\bin\ecs check tests --fix --config tools/ecs/config/default.php
) else (
    php ..\..\..\vendor\bin\ecs check tests --fix --config tools/ecs/config/default.php
)
