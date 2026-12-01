## Run your app on a mobile device
npm run build
php artisan native:run


# Apple Distribution

These credentials are generated in App Store Connect. Here's where to find them:

IOS_API_KEY_ID
Go to App Store Connect
Click Users and Access → Integrations → App Store Connect API
Click the + button to create a new API key
Select the role (usually Developer or App Manager)
Click Generate
Copy the Key ID (this is your IOS_API_KEY_ID)
Download the .p8 file (this is the private key you're base64-encoding as IOS_API_KEY)
IOS_API_ISSUER_ID
In the same App Store Connect API section
Look at the top of the page for Issuer ID (appears above the API keys table)
Copy this value (this is your IOS_API_ISSUER_ID)
Note: The Issuer ID is the same for all API keys in your organization and is essentially your Team ID.

Summary for your workflow:
IOS_API_KEY_ID: From the generated App Store Connect API key
IOS_API_ISSUER_ID: Your organization's Issuer ID (visible in App Store Connect API section)
IOS_API_KEY: The .p8 file you download (base64 encoded as shown in line 139)
These should be added as secrets in your GitHub repository settings under Settings → Secrets and variables → Actions.

Option 1: Create a new Provisioning Profile for com.tercad.fantasyland
Go to Apple Developer
Certificates, Identifiers & Profiles → Identifiers
Click + to register a new App ID if com.tercad.fantasyland doesn't exist
App ID: com.tercad.fantasyland
Description: Fantasyland
Go to Profiles
Click + to create a new provisioning profile
Select App Store
Select the com.tercad.fantasyland App ID
Select your distribution certificate
Name it: Fantasyland Distribution
Download the profile
Base64 encode and add to GitHub Secrets as IOS_PROVISIONING_PROFILE
Option 2: Update .env to match existing profile (Quickest)
If you want to keep using the existing com.tercad.fingrom profile, update your .env:

Recommended: Use Option 1 if this app should be com.tercad.fantasyland. The provisioning profile you currently have is for a different app (fingrom).


# Database creation

php artisan make:migration create_map_table


NOTE: it looks like migrations were not applied during the aplication start. How to fix?

> SQLSTATE[HY000]: General error: 1 no such table: maps (Connection: sqlite, Database: /data/user/0/com.tercad.fantasyland/app_storage/persisted_data/database/database.sqlite, SQL: select * from "maps" where "location_id" = 15 and "place_id" = 11 and "z" = 0)


The issue is a table name mismatch. The migration creates map (singular), but Eloquent's default convention looks for maps (plural).

Fix 1: Update the migration to use maps (recommended)

> Schema::create('maps', function (Blueprint $table) {

Or Fix 2: Tell the Model to use map table
Add this to Map.php:

> protected $table = 'map';


composer require nativephp/mobile-background-tasks
php artisan native:plugin:register nativephp/mobile-background-tasks


# Install the package
composer require srwiez/nativephp-mobile-screen

# Publish the plugins provider (first time only)
php artisan vendor:publish --tag=nativephp-plugins-provider

# Register the plugin
php artisan native:plugin:register srwiez/nativephp-mobile-screen

# Verify registration
php artisan native:plugin:list

To use the Native JavaScript library, you must install the plugin in your package.json file. Add the following section to the JSON:

{
    "dependencies": {
        ...
    },
    "imports": {
        "#nativephp": "./vendor/nativephp/mobile/resources/dist/native.js"
    }
}

