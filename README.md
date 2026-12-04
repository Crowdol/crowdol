# WordPress login for https://crowdol.vercel.app

This package makes `https://crowdol.vercel.app/wp-admin` open the real WordPress login, keeps the WordPress session working on that domain, and lets the Vercel site check who is logged in.

## What I assumed

- Your public site runs on Vercel at `https://crowdol.vercel.app`. If you add a custom domain later, change it in `wp-config-snippet.php` (three places) and in the allowed-host list.
- WordPress runs separately as the content backend, for example at `cms.crowdol.vercel.app`. Change `cms.example.com` to the real address.
- The Vercel site uses Next.js for the optional protected pages. The rewrites and the WordPress files work with any framework.

If you meant something else, such as visitors signing in to the Vercel site with their WordPress username and password through your own login form, tell me and I will build that version instead.

## Files

| File | Where it goes |
| --- | --- |
| `vercel.json` | Root of the Vercel project. Sends `/wp-admin`, `/wp-login.php`, `/wp-json`, `/wp-includes` and `/wp-content` to WordPress. |
| `wp-config-snippet.php` | Paste into `wp-config.php` on the WordPress server. |
| `crowdol-vercel-login-bridge.php` | Upload to `wp-content/mu-plugins/` on the WordPress server. Adds `/wp-json/crowdol/v1/session`. |
| `middleware.ts` | Root of the Next.js project. Protects `/members/*` and `/dashboard/*`. |
| `app/api/me/route.ts` | Optional. Returns the logged-in user as JSON at `/api/me`. |
| `crowdol-login-branding.php` and `crowdol-login-logo.png` | Upload both to `wp-content/mu-plugins/`. Styles the WordPress login page in Crowdol blue and Fraunces, with the logo linking to the public site. |
| `.env.example` | Environment variables to add in Vercel. |

## Notes for a vercel.app address

- **Use the production address only.** WordPress is set to one public address, so preview deployments such as `crowdol-git-main-....vercel.app` will not complete a login. Test on production or a staging copy with its own settings.
- **Cookies stay on one host.** `vercel.app` is a shared domain, so login cookies belong to `crowdol.vercel.app` alone. That is fine for this setup.
- **Shortcuts.** `/login` and `/wp-login` now redirect to `/wp-login.php`. If your Next.js app already has a `/login` page, delete that redirect from `vercel.json`.
- **The one missing detail** is the address of your WordPress site. Put it in `vercel.json` and `WP_ORIGIN`.

## Setup

1. **Move WordPress to its own address.** Use a subdomain such as `cms.crowdol.vercel.app` with HTTPS. Keep the database and files as they are.
2. **Edit `wp-config.php`.** Paste `wp-config-snippet.php` above the "stop editing" line and replace `crowdol.vercel.app` with your public domain. This makes WordPress build its links, redirects and cookies for the Vercel address.
3. **Upload the bridge plugin and the branding plugin** (with the logo file) to `wp-content/mu-plugins/`. Create the folder if it does not exist.
4. **Edit `vercel.json`.** Replace `cms.example.com` with your WordPress address. Commit it to the root of the Vercel project.
5. **Add environment variables** in Vercel (Settings, Environment Variables): `WP_ORIGIN` and, if you want role limits, `ALLOWED_ROLES`.
6. **Add `middleware.ts`** and, if wanted, `app/api/me/route.ts`. Deploy.

## Test it on staging first

- Open `/wp-admin` on the Vercel domain. You should land on the WordPress login at `/wp-login.php`, still on the Vercel domain.
- Log in. You should reach the dashboard at `/wp-admin/` without a redirect loop.
- Open `/api/me`. It should return `{"loggedIn":true,...}` with your name and roles.
- Log out and open `/members`. You should be sent to the login and then returned to `/members`.
- Open `https://crowdol.vercel.app/wp-json/crowdol/v1/session` in a private window. It should return `{"loggedIn":false}`.

## Security

- Turn on two-step login for every administrator account (a two-factor plugin) before exposing `/wp-admin` on the public domain.
- Add a rate limit for `/wp-login.php` in the Vercel firewall, and a login-limiting plugin in WordPress.
- Block `xmlrpc.php`. It is not rewritten in `vercel.json`, and you should block it on the WordPress server too.
- Restrict direct access to the WordPress origin if your host allows it, so people use the Vercel address.
- The session endpoint reveals nothing unless the request carries a valid WordPress login cookie.

## Known limits and troubleshooting

- **Redirect loop after login.** Check that `WP_HOME`, `WP_SITEURL` and `COOKIEHASH` use exactly your public domain, and that the forwarded-host block in the snippet runs. Clear cookies and try again.
- **Large uploads.** Uploading big files through `/wp-admin` on the Vercel domain may hit request size limits. Upload large media directly on the WordPress address, or check Vercel's current limits for your plan.
- **Plugins that build absolute URLs** may still print the WordPress address. Fix them in the plugin settings or with a search-and-replace on stored URLs.
- **Scheduled tasks.** WordPress needs its own cron or a real server cron on the origin. Do not rely on visits to the Vercel site to trigger it.
- **Behaviour of Vercel rewrites to outside servers** (host headers, cookies, size limits) can change. Confirm against Vercel's current documentation when you deploy.
- I could check the syntax of the files but could not run them against a live WordPress and Vercel setup, so test on staging before production.
