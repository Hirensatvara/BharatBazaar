# Deploying BharatBazaar to Render (`https://bharatbazaar.onrender.com`)

## 1. Create Free Managed MySQL Database
Render hosts the PHP/Docker container, and you can connect a free managed MySQL database such as **TiDB Cloud Starter** or **Aiven Free MySQL**:
1. Create a database (e.g., `bharatbazaar`).
2. Copy the connection details: `DB_HOST`, `DB_PORT` (usually `3306` or `4000` for TiDB), `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
3. Keep `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` enabled for TLS connections.

## 2. Deploy to Render via GitHub
1. Push this repository to GitHub (`.env` and `/vendor` are ignored by `.gitignore`).
2. In **Render Dashboard**, click **New + -> Blueprint** (or **New + -> Web Service** using `Docker` runtime) and select your GitHub repo.
3. Choose **Name**: `bharatbazaar` *(gives URL `https://bharatbazaar.onrender.com`)* and **Free** plan.
4. Set required secret Environment Variables (see `render.yaml` / `.env.production.example`):
   - `APP_KEY` (generated automatically if using Blueprint, or generate locally via `php artisan key:generate --show`)
   - `APP_URL=https://bharatbazaar.onrender.com`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_WEBHOOK_SECRET`, `RAZORPAY_MODE=live` (or `test` during staging)
   - `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`
   - `GOOGLE_MAIL_WEBHOOK_URL` & `GOOGLE_MAIL_WEBHOOK_TOKEN` *(recommended on Render Free plan so OTP emails send directly from your Gmail over HTTPS port 443—no custom domain needed)*
   - *(Optional alternative if you own a custom domain: `BREVO_API_KEY`)*
5. Deploy! The container automatically runs `php artisan migrate --force`, seeds initial store data when `users` is empty (`RUN_SEED_ON_EMPTY=true`), links `public/storage`, and caches config/routes/views.

## 3. Configure Razorpay Webhook
In **Razorpay Dashboard -> Account & Settings -> Webhooks -> + Add New Webhook**:
- **Webhook URL:** `https://bharatbazaar.onrender.com/webhooks/razorpay`
- **Secret:** Same value as `RAZORPAY_WEBHOOK_SECRET` in Render Environment Variables
- **Active Events:** `payment.captured`, `order.paid`, `payment.failed`
