# Sellsoft Application

A Laravel and Vue.js application for managing billing, inventory, contacts, vendors, purchases, sales orders, quotations, and reports.

## Requirements

- PHP 7.3 or PHP 8.x
- Composer
- Node.js and npm
- Apache or another local web server
- MySQL or MariaDB

## Installation

1. Install PHP dependencies:

```bash
composer install
```

2. Install JavaScript dependencies:

```bash
npm install
```

3. If `.env` is missing, create it from an environment template and update the required values.

4. Generate the Laravel application key:

```bash
php artisan key:generate
```

5. Configure the application and database values in `.env`, including `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.

6. Create the database, then run the migrations and seeders:

```bash
mysql -u root -p -e "CREATE DATABASE database_name;"
php artisan migrate
php artisan db:seed
```

## Local Web Server

Configure the server document root to the application's `public` directory.

Example Apache virtual host:

```apache
<VirtualHost *:80>
    ServerAdmin webmaster@localhost
    ServerName sellsoft.local
    DocumentRoot /path/to/project/public

    ErrorLog ${APACHE_LOG_DIR}/sellsoft-error.log
    CustomLog ${APACHE_LOG_DIR}/sellsoft-access.log combined
</VirtualHost>
```

Add this entry to the local hosts file:

```text
127.0.0.1 sellsoft.local
```

Restart or reload Apache after updating the virtual host and hosts-file configuration.

## Permissions

Grant write access to Laravel storage and public upload directories:

```bash
chmod -R 777 storage
chmod -R 777 bootstrap/cache
chmod -R 777 public/CategoryImages
chmod -R 777 public/ManufacturerImages
chmod -R 777 public/OrganizationImages
chmod -R 777 public/ProductImages
chmod -R 777 public/ImportFiles
```

On Windows or restricted hosting environments, apply the equivalent writable permissions instead of using the command above.

Create the public storage link:

```bash
php artisan storage:link
```

## Frontend Development

Build assets once:

```bash
npm run development
```

Watch assets while developing:

```bash
npm run watch
```

## Troubleshooting

If unexpected errors appear, clear cached Laravel configuration and try again:

```bash
php artisan cache:clear
php artisan config:clear
php artisan config:cache
php artisan route:clear
```

## Importing Initial Data

CSV templates are available in `Import_files/`.

To import records:

1. Open the appropriate module.
2. Select **Actions**, then **Import**.
3. Browse to `Import_files/`.
4. Select the matching CSV file.

| Module | Import file |
| --- | --- |
| Categories | `Import_files/CategoryListImport.csv` |
| Contacts | `Import_files/ContactListImport.csv` |
| Products | `Import_files/ItemListImport.csv` |
| Manufacturers | `Import_files/ManufacturerListImport.csv` |
| Vendors | `Import_files/VendorListImport.csv` |

## Adding Settings

Settings that require a new database value should be added through a migration and included in the relevant database seeder. Re-run the seeders after seeding changes:

```bash
php artisan db:seed
```

## Testing

Run the automated test suite:

```bash
php artisan test
```

## License

Application dependencies retain their respective licenses.
