// Next.js middleware (project root, next to package.json).
// Sends visitors without a WordPress login to /wp-login.php, then back to the page they asked for.
import { NextRequest, NextResponse } from 'next/server';

// Pages that need a WordPress login. Change to suit your site.
export const config = { matcher: ['/members/:path*', '/dashboard/:path*'] };

type Session = {
  loggedIn: boolean;
  user?: { id: number; name: string; roles: string[] };
};

export async function middleware(req: NextRequest) {
  const origin = process.env.WP_ORIGIN; // e.g. https://cms.example.com
  if (!origin) return new NextResponse('WP_ORIGIN is not set', { status: 500 });

  let session: Session = { loggedIn: false };
  try {
    const res = await fetch(`${origin}/wp-json/crowdol/v1/session`, {
      headers: { cookie: req.headers.get('cookie') ?? '' },
      cache: 'no-store',
    });
    if (res.ok) session = (await res.json()) as Session;
  } catch {
    // If WordPress cannot be reached, treat the visitor as logged out.
  }

  // Optional: limit access to certain roles, e.g. ALLOWED_ROLES="administrator,editor".
  const allowed = (process.env.ALLOWED_ROLES ?? '')
    .split(',')
    .map((r) => r.trim())
    .filter(Boolean);
  const roleOk =
    allowed.length === 0 || (session.user?.roles ?? []).some((r) => allowed.includes(r));

  if (session.loggedIn && roleOk) return NextResponse.next();

  const login = new URL('/wp-login.php', req.url);
  login.searchParams.set('redirect_to', req.nextUrl.href);
  return NextResponse.redirect(login);
}
