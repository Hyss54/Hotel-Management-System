# Deployment Guide for Gold Plus Hotel (Railway)

This guide explains how to deploy the Hotel Management System to Railway.

## Prerequisites
1. A **GitHub** account with this repository pushed to it.
2. A **Railway** account (connect it to your GitHub).

## Step-by-Step Deployment

### 1. Create a New Project
- Log in to [Railway](https://railway.app/).
- Click **New Project** > **Deploy from GitHub repo**.
- Select this repository.

### 2. Add MySQL Database
- In your Railway project, click **New** > **Database** > **MySQL**.
- Railway will automatically provision a database and inject variables like `MYSQLHOST`, `MYSQLUSER`, etc.

### 3. Configure Environment Variables
Go to the **Variables** tab of your app service and add:

| Key | Value/Source |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Copy from your local `.env` |
| `APP_URL` | Your Railway domain (e.g., `https://gold-plus-hotel.up.railway.app`) |
| `SESSION_SECURE_COOKIE` | `true` |
| `LOG_CHANNEL` | `errorlog` or `stack` |
| `LOG_LEVEL` | `error` |

*Note: You don't need to set `DB_*` variables manually; the app is configured to use Railway's `MYSQL*` variables automatically.*

### 4. Build and Deployment
Railway will detect the `nixpacks.toml` and automatically:
- Install PHP 8.2 and extensions.
- Install Composer and NPM dependencies.
- Build frontend assets (`npm run build`).
- Run migrations and seed structural data (`php artisan migrate --force`, `php artisan db:seed --force`).
- Start the server.

### 5. Access the System & Security Hardening
Once the deployment is finished:
- Go to your Railway URL.
- Log in with default seed credentials:
    - **Email**: `admin@goldplushotel.com`
    - **Password**: `password`
- **CRITICAL SECURITY STEP**: Navigate immediately to **Profile** or **User Management** (`/profile` or `/users`) and change the administrator email and password to a strong, unique password. Public self-registration is permanently disabled for system security.

## Troubleshooting
- **Build Fails**: Check the "Deployments" tab for logs.
- **Database Connection**: Ensure the MySQL plugin was added to the same project.
- **Missing Assets**: Ensure `NIXPACKS_NX_VITE_BUILD` or similar isn't causing issues (default config handles it).

---

# Deployment Guide for Vercel

This section explains how to deploy the Hotel Management System to **Vercel** as a PHP serverless application.

## Prerequisites
1. A **GitHub** account with this repository pushed to it.
2. A **Vercel** account (connect it to your GitHub).
3. A **remote MySQL database** (Vercel has no built-in DB). Use one of:
   - [PlanetScale](https://planetscale.com/)
   - [Aiven](https://aiven.io/)
   - [Railway MySQL](https://railway.app/) (just the database)
   - [DigitalOcean Managed MySQL](https://www.digitalocean.com/products/managed-databases-mysql)

## How It Works

Vercel runs PHP through the `vercel-php` community runtime as serverless functions. The setup includes:

- **`vercel.json`** — Routes all requests to `api/index.php` (the serverless entrypoint), while static assets (`/build/`, `/images/`, etc.) are served directly from the `public/` output directory.
- **`api/index.php`** — Forwards requests into Laravel's `public/index.php`.
- **`api/php.ini`** — Configures PHP extensions (pdo_mysql, mbstring, gd, etc.).
- **`public/index.php`** — Enhanced with Vercel detection to create writable directories under `/tmp` and redirect the storage path there (since Vercel's filesystem is read-only except for `/tmp`).

## Step-by-Step Deployment

### 1. Import the Project
- Log in to [Vercel](https://vercel.com/).
- Click **Add New** > **Project** > **Import Git Repository**.
- Select this repository.

### 2. Configure Environment Variables
In **Settings → Environment Variables**, add:

| Key | Value |
|---|---|
| `APP_KEY` | Generate with `php artisan key:generate --show` |
| `APP_URL` | `https://your-project.vercel.app` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | Your remote MySQL host |
| `DB_PORT` | `3306` |
| `DB_DATABASE` | Your database name |
| `DB_USERNAME` | Your database user |
| `DB_PASSWORD` | Your database password |

> All other env vars (`APP_ENV`, `SESSION_DRIVER`, `CACHE_STORE`, etc.) are pre-configured in `vercel.json` with serverless-compatible defaults.

### 3. Prepare Your Database
Before the first deployment, run migrations against your remote database from your local machine:

```bash
# Update your local .env with the remote DB credentials, then:
php artisan migrate --force
php artisan db:seed --force
```

### 4. Deploy
Click **Deploy**. Vercel will:
1. Install Composer & NPM dependencies.
2. Build Vite/Tailwind assets (`npm run build`).
3. Package `api/index.php` as a serverless function.
4. Serve static files from `public/`.

### 5. Access & Security
- Visit your Vercel URL.
- Log in with:
  - **Email**: `admin@goldplushotel.com`
  - **Password**: `password`
- **⚠️ Immediately change the admin password** via Profile or User Management.

## Important Limitations on Vercel

| Limitation | Impact | Workaround |
|---|---|---|
| **Read-only filesystem** | Cannot write to `storage/` at runtime | Storage path redirected to `/tmp` automatically |
| **No persistent `/tmp`** | Logs, cached views are per-invocation | Use `stderr` logging (pre-configured), `array` cache |
| **No background workers** | Queued jobs won't process in the background | `QUEUE_CONNECTION=sync` (pre-configured) |
| **10s function timeout** (Hobby) | Long PDF generation may timeout | Upgrade to Pro for 60s timeout |
| **No file uploads persistence** | Uploaded files in `/tmp` disappear between requests | Use cloud storage (S3, Cloudflare R2) for uploads |

## Troubleshooting

- **500 error on first load**: Ensure `APP_KEY` is set in Vercel environment variables.
- **Database connection refused**: Verify your DB host allows connections from Vercel's IPs (most managed DB providers do by default).
- **Missing styles/JS**: Check that `npm run build` ran successfully in the build logs.
- **"Class not found" errors**: Ensure `composer install` completed; check that `api/composer.json` matches the main `composer.json` requirements.
- **DomPDF errors**: The `gd` extension is enabled in `api/php.ini`; if issues persist, check Vercel function logs.

## Reference File: `.env.vercel`
See [`.env.vercel`](.env.vercel) for a complete reference of all environment variables with comments.
