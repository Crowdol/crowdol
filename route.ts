// Optional: lets pages or client code ask "who is logged in?" without exposing the WordPress origin.
import { NextRequest, NextResponse } from 'next/server';

export const dynamic = 'force-dynamic';

export async function GET(req: NextRequest) {
  const origin = process.env.WP_ORIGIN;
  if (!origin) return NextResponse.json({ loggedIn: false }, { status: 500 });

  const res = await fetch(`${origin}/wp-json/crowdol/v1/session`, {
    headers: { cookie: req.headers.get('cookie') ?? '' },
    cache: 'no-store',
  });
  const data = res.ok ? await res.json() : { loggedIn: false };
  return NextResponse.json(data, { headers: { 'Cache-Control': 'private, no-store' } });
}
