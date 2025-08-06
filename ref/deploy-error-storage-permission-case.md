# Laravel Deployment on Plesk: Fixing 403 Forbidden for /storage Access

## 🧾 Problem Summary

After deploying a Laravel app via Git to a Plesk-managed server, accessing media files via `https://domain.com/storage/...` returned the following error:

```
403 Forbidden
You don't have permission to access this resource.
```

## 🕵️‍♂️ Investigation

- Laravel uses a symbolic link `public/storage -> storage/app/public` created via `php artisan storage:link`.
- Image URLs like `https://domain.com/storage/gallery/...` should follow this symlink.
- `.htaccess` was configured correctly, including rewrite rules for `/storage/...`, but the error persisted.
- Files existed at the correct location: `storage/app/public/gallery/...`
- Symlink existed: `public/storage -> /absolute/path/to/storage/app/public`

## ❌ False Leads

- Spent time updating `.htaccess` rules — but the rewrite rules had **no effect** on the 403 issue.
- Re-clearing and re-caching Laravel's config, route, and view caches also had **no impact**.

## ✅ Root Cause

The symbolic link `public/storage` was originally created as **root** user:

```
lrwxrwxrwx 1 root root ... public/storage -> /.../storage/app/public
```

Apache (running as user `protoys.online`) could not follow this symlink → resulting in `403 Forbidden`.

## 🛠️ Final Fix

```bash
rm public/storage
sudo -u protoys.online /opt/plesk/php/8.1/bin/php artisan storage:link
chown -h protoys.online:psacln public/storage
chown -R protoys.online:psacln storage
chmod -R 755 storage
chmod -R 755 public/storage
```

## ✅ Final Result

URL like:

```
https://gallery-backend.protoys.online/storage/gallery/EVENT_DEV/A_0001/image0001.jpg
```

…is now accessible with **no 403 error**.

## 📌 Key Lesson

> **This issue was NOT related to **``**.** It was purely a **filesystem ownership and permission** problem with the symlink and storage folder.

---

## 🧠 Best Practice

- Always run `php artisan storage:link` as the **web server user** (e.g., `protoys.online`) in production.
- After linking, ensure correct ownership and permissions:
  ```bash
  chown -h youruser:yourgroup public/storage
  chown -R youruser:yourgroup storage
  chmod -R 755 storage
  chmod -R 755 public/storage
  ```

