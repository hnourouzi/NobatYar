# NobatYar

NobatYar is a single-user appointment scheduling application built with Laravel and Livewire. It is designed to manage customers, services, business working hours, and appointments. The project also uses NativePHP Mobile to package the application as an Android app.

## Tech stack

- PHP 8.3+
- Laravel 13
- Livewire 4
- Laravel Fortify
- SQLite by default
- NativePHP Mobile 4.10.x
- Vite Plus, Tailwind CSS
- Pest, Laravel Pint, and Larastan

## Features

- Customer and service management
- Appointment booking, updating, cancellation, and completion
- Service price and duration calculation
- Appointment time-conflict checks
- Business working-hours settings
- Authentication with Fortify, including the authentication features enabled by the application

## Requirements

For local development:

- PHP 8.3 or newer with the required Laravel PHP extensions
- Composer
- Node.js and npm
- SQLite (or another database supported by the project configuration)

For Android builds on Windows:

- Android Studio with Android SDK and SDK Platform-Tools
- JDK 21 (the tested setup uses JDK 21)
- 7-Zip installed at `C:\\Program Files\\7-Zip`, or configure `NATIVEPHP_7ZIP_LOCATION`
- An Android device with USB debugging enabled (optional, but useful for installing directly)

## Local setup

Clone the repository and enter the project directory:

```bash
git clone https://github.com/hnourouzi/NobatYar.git
cd NobatYar
```

Install PHP dependencies and create the environment file:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.

Install JavaScript dependencies and build frontend assets:

```bash
npm install
npm run build
```

The default database connection is SQLite. Make sure the SQLite database file exists before running migrations.

On Linux/macOS:

```bash
mkdir -p database
touch database/database.sqlite
```

On Windows PowerShell:

```powershell
New-Item -ItemType Directory -Force database | Out-Null
New-Item -ItemType File -Force database/database.sqlite | Out-Null
```

Finally, run the migrations:

```bash
php artisan migrate
```


## Create the initial owner

NobatYar is a single-user application and does not provide public registration. After running the migrations, create the initial owner account with the dedicated Artisan command:

```bash
php artisan app:create-owner
```

The command interactively asks for:

- Owner name
- Phone number
- Password (entered securely, without echoing it in the terminal)
- Password confirmation

The password must contain at least 8 characters. The command hashes the password before saving it. It also checks whether a user already exists and will not create another owner if the application already has a user account.

Run this command once for a fresh installation. Do not add owner credentials to seeders, source control, or command-line arguments.

Set `NATIVEPHP_APP_ID` in your local `.env` to a unique reverse-domain identifier before building the Android app, for example:

```dotenv
NATIVEPHP_APP_ID=com.example.nobatyar
NATIVEPHP_APP_VERSION=DEBUG
```

Do not use the example application ID for a published app. Choose an identifier owned by your application and keep it stable between releases.

Start the development server:

```bash
composer dev
```

## SMS notifications

The project includes a custom Laravel notification channel at `app/Notifications/Channels/SmsChannel.php`.

**No SMS provider is currently integrated.** The channel currently writes the recipient phone number and SMS message to the Laravel log; it does not send a real text message.

Each project user/deployer is expected to connect their preferred SMS gateway. Implement the provider request inside `SmsChannel::sendSms()` (or replace the channel with a provider-specific implementation), add the provider credentials to their own environment/configuration, and never commit API keys or secrets. Check the provider's API documentation for authentication, request format, delivery response, and error handling.

Until a real provider is configured, SMS notifications are log-only. Avoid enabling this behavior with real customer data in production because phone numbers and message contents are written to application logs.

## Build an Android APK (Windows)

The following steps document the Windows debug APK workflow that has been used successfully with this project. The debug APK is intended for testing, not public distribution.

### 1. Configure Android build tools

Install Android Studio and the Android SDK, including **SDK Platform-Tools**. Install **JDK 21** (Temurin 21 is one option). The tested Gradle setup did not work with JDK 25.

Set the environment variables in PowerShell. Replace the SDK path with the path shown in Android Studio's SDK Manager:

```powershell
$sdk = "C:\\path\\to\\Android\\Sdk"
[Environment]::SetEnvironmentVariable("ANDROID_HOME", $sdk, "User")
$path = [Environment]::GetEnvironmentVariable("Path", "User")
[Environment]::SetEnvironmentVariable("Path", "$path;$sdk\\platform-tools", "User")
$jdk = (Get-ChildItem "C:\\Program Files\\Eclipse Adoptium\\jdk-21*" | Select-Object -First 1).FullName
[Environment]::SetEnvironmentVariable("JAVA_HOME", $jdk, "User")
```

Close and reopen your terminal and IDE, then verify:

```powershell
adb version
echo $env:JAVA_HOME
```

### 2. Prepare NativePHP

From the project directory:

```powershell
composer install
npm install
php artisan native:install
npm run build -- --mode=android
```

The NativePHP Mobile dependency is already declared in `composer.json`; you should not need to run `composer require nativephp/mobile` for a normal project setup.

If the NativePHP Artisan commands are not available after installing Composer dependencies, verify that `nativephp/mobile` is installed with `composer show nativephp/mobile`.

### 3. Build and install a debug APK

Connect an Android phone with USB debugging enabled and confirm that it is detected:

```powershell
adb devices
php artisan native:run android --build=debug
```

This command bundles the current application, builds the debug APK, and installs it on the connected device. The first build can take significantly longer while Gradle downloads the Android build tools and dependencies.

### 4. Build without a connected phone

If NativePHP has already generated the Android project, Gradle can build the APK directly:

```powershell
Set-Location nativephp\android
.\gradlew.bat assembleDebug
```

Running Gradle directly does not bundle newer Laravel/frontend changes. Run the NativePHP bundling/build command again when you need those changes included.

### 5. Find and install the APK

The debug APK is generated at:

```text
nativephp\android\app\build\outputs\apk\debug\app-debug.apk
```

Copy it to the Android device, open it, and allow installation from unknown sources if Android asks.

### Release builds

A debug APK is for testing only. For a signed release package, configure Android signing credentials and build a release package:

```powershell
php artisan native:credentials android
php artisan native:package android --build-type=release
```

For a Google Play App Bundle, use:

```powershell
php artisan native:package android --build-type=bundle
```

Keep the signing keystore and its passwords backed up securely and out of version control. Use a stable `NATIVEPHP_APP_ID`, a release value for `NATIVEPHP_APP_VERSION`, and increment the build/version code as required for subsequent store uploads.

## Tests and code quality

Run the test suite:

```bash
php artisan test
```

Run the project's configured quality checks:

```bash
composer lint:check
composer types:check
```

## Notes

- `composer.lock` is committed. Use `composer install` to install the tested dependency versions.
- NativePHP Mobile is constrained to the compatible 4.10 release line in `composer.json`.
- Android build steps above are documented for Windows. Other operating systems may require different SDK/JDK setup commands.
- Never commit your local `.env`, SMS provider credentials, signing keystore, or signing passwords.
