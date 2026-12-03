# Linkora ko InfinityFree par FREE live karna

Is guide se Linkora ek free link par live hoga, jaise `https://linkora.infinityfreeapp.com`.
Na domain kharidna padega, na hosting.

> **Pehle se check kiya hua:** Linkora InfinityFree ke **PHP 8.4** par chalta hai (60/60 tests pass).
> Is package ko Apache par chalakar dekha gaya: `.env`, code, logs aur `vendor` browser se nahi khulte.

> **Kabhi share mat kariye:** `.env` file, database/FTP password, Gmail app password. Inko chat, screenshot ya GitHub par mat daaliye.

---

## Free plan mein kya milega, kya nahi

| ✅ Milega | ⚠️ Seemayein |
|---|---|
| Poora Linkora: login, dashboard, profile pages, admin | Speed shared server jitni |
| Free subdomain + free SSL (https) | SSH/Terminal nahi, isliye sab kuch File Manager/FTP se |
| MySQL database + phpMyAdmin | Cron jobs nahi, isliye raat ka auto-backup nahi chalega (khud backup lijiye) |
| Gmail SMTP se login code email | Ek file 10 MB se badi upload nahi hoti (photos 2 MB tak hi hain, theek hai) |

---

## Step 1 — Account aur website banaiye

1. https://www.infinityfree.com par **Sign up** kariye (free).
2. **Create Account** → **Subdomain** chuniye, jaise `linkora` + `.infinityfreeapp.com`.
3. Account ban jaane ke baad **Control Panel** kholiye. Wahan yeh likh lijiye (sirf apne paas):
   - **FTP hostname / username / password** (Account → FTP Details)
   - **MySQL hostname** (jaise `sql123.infinityfree.com`)

---

## Step 2 — Database banaiye

Control Panel → **MySQL Databases**:
1. Naya database banaiye, jaise `linkora`. Pura naam kuch aisa banega: `if0_12345678_linkora`.
2. Database ka **naam, username, password aur hostname** note kariye. Password aksar aapka hosting account password hota hai, panel mein dikh jaata hai.

### Data daalna (phpMyAdmin se)

Apne computer ka abhi ka data (aapka account, links, themes, plans) le jaane ke liye:

1. **Apne computer par:** XAMPP chalu karke http://localhost/phpmyadmin kholiye → left mein **linkora** database → upar **Export** → **Quick**, Format **SQL** → **Export**. Ek `linkora.sql` file download hogi.
2. **InfinityFree par:** Control Panel → MySQL Databases → apne database ke saamne **phpMyAdmin** → **Import** → `linkora.sql` chuniye → **Import**.

> Isse aapke computer ke test users aur data bhi chale jaayenge. Admin login wahi rahega jo local par hai.

---

## Step 3 — Upload ke liye files banaiye (apne computer par)

Project folder mein **Git Bash** kholiye aur chalaiye:

```bash
bash deploy/build-package.sh infinityfree
```

Isse `dist/infinityfree/htdocs/` folder banega. Usmein:
- poora app, production `vendor` ke saath
- suraksha wali `.htaccess`
- PHP notices band (`display_errors` off)

Isme aapki `.env`, uploads, logs aur tests **nahi** hote.

---

## Step 4 — `.env` banaiye (upload se pehle, apne computer par)

1. `dist/infinityfree/htdocs/.env.production.example` ki copy banaiye, aur naam rakhiye `dist/infinityfree/htdocs/.env`.
2. Usme yeh bhariye:

| Setting | Kya daalna hai |
|---|---|
| `APP_URL` | `https://linkora.infinityfreeapp.com` (aapka subdomain) |
| `APP_KEY` | project folder mein `php artisan key:generate --show` chalaiye; jo `base64:...` aaye woh poora daaliye |
| `APP_DEBUG` | `false` |
| `FORCE_HTTPS` | pehle `false`; Step 6 (SSL) ke baad `true` |
| `TRUSTED_PROXIES` | `*` |
| `LINKORA_DOMAIN` | `linkora.infinityfreeapp.com` |
| `PUBLIC_PATH` | **khaali chhod dijiye** |
| `DB_HOST` | Step 1 wala MySQL hostname (`sql123.infinityfree.com`), **localhost nahi** |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Step 2 wale |
| `MAIL_HOST` / `MAIL_USERNAME` / `MAIL_PASSWORD` | `smtp.gmail.com` / aapka Gmail / Gmail **app password** (jo local `.env` mein hai wahi) |
| `MAIL_FROM_ADDRESS` | wahi Gmail address |
| `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` | local `.env` wale |
| `GOOGLE_REDIRECT_URI` | `https://linkora.infinityfreeapp.com/auth/google/callback` |

`ADMIN_EMAIL` / `ADMIN_PASSWORD` sirf naye database ke liye hain. Agar Step 2 mein data import kiya hai, to inki zaroorat nahi.

---

## Step 5 — FileZilla se upload kariye

1. **FileZilla** install kariye (https://filezilla-project.org, sirf official site se).
2. Upar bhariye: Host = FTP hostname (jaise `ftpupload.net`), Username, Password, Port `21` → **Quickconnect**.
3. FileZilla menu mein **Server → Force showing hidden files** on kariye, taaki `.htaccess` aur `.env` bhi upload hon.
4. Right side (server) par **`htdocs`** folder kholiye. Usme pehle se padi default files (`index2.html` jaisi) delete kar dijiye.
5. Left side (computer) par `dist\infinityfree\htdocs` folder kholiye, uske **andar ki saari files aur folders** select karke right side `htdocs` mein drag kariye.
6. Lagbhag 6,600 files hain, isliye 10–30 minute lag sakte hain. Neeche **Failed transfers** tab mein kuch bacha ho to right-click → **Reset and requeue**.

Sahi hone par server par aisa dikhega:
```
htdocs/
├── .htaccess      ← zaroori
├── .env           ← zaroori
├── app/  bootstrap/  config/  database/  public/  resources/  routes/  storage/  vendor/
└── artisan, composer.json, ...
```

---

## Step 6 — SSL (https) chalu kariye

Control Panel → **Free SSL Certificates** → apna subdomain → certificate install kariye (kuch minute lagte hain).
Phir server par `htdocs/.env` mein `FORCE_HTTPS=true` kar dijiye (FileZilla mein right-click → View/Edit).

---

## Step 7 — Google login

Google Cloud Console → Clients → Linkora wala client (`10842905…`) → **Authorized redirect URIs** mein jodiye:
```
https://linkora.infinityfreeapp.com/auth/google/callback
```
**Save** dabaiye. Lagu hone mein 5 minute se kuch ghante lag sakte hain. Is baar link badlega nahi.

---

## Step 8 — Check kariye

- [ ] `https://linkora.infinityfreeapp.com` khulta hai (download nahi hota)
- [ ] `https://linkora.infinityfreeapp.com/.env` → **403 Forbidden** aana chahiye (secret safe hain)
- [ ] Naye email se sign up → 6-digit code email mein aata hai
- [ ] Profile photo upload karke dikhti hai
- [ ] `/admin` par admin login hota hai → **admin password turant badliye**
- [ ] Google se login (Step 7 lagu hone ke baad)

---

## Kuch galat ho to

| Dikkat | Hal |
|---|---|
| **500 error** | Server ki `.env` mein thodi der ke liye `APP_DEBUG=true` kariye, error padhiye, phir **wapas `false`**. Aksar wajah: `DB_HOST` galat (localhost likha), ya `APP_KEY` khaali |
| **"Database connection" error** | `DB_HOST` panel wala hostname ho, `DB_DATABASE`/`DB_USERNAME` ke aage `if0_..._` laga ho |
| **Page bina design (CSS nahi)** | `htdocs/.htaccess` upload nahi hua; FileZilla mein hidden files on karke dobara upload kariye |
| **Login code email nahi aata** | Gmail **app password** sahi hai, `MAIL_PORT=587`, `MAIL_ENCRYPTION=tls` |
| **Redirect loop / "too many redirects"** | SSL lagne se pehle `FORCE_HTTPS=true` kar diya; pehle SSL lagaiye ya `false` kariye |
| Pehli baar kholne par ek chhota "checking browser" page | InfinityFree ka apna bot-check hai; normal browser mein apne aap aage badh jaata hai |

## Baad mein update karna

Code badalne ke baad `bash deploy/build-package.sh infinityfree` dobara chalaiye aur FileZilla se badli hui files upload kariye.
**Server ki `.env` aur `storage/app/public/` (users ki photos) ko overwrite mat kariye.**
