import { NextResponse } from "next/server";

import { withApiHandler } from "@/lib/api";
import { checkHealth } from "@/services/health.service";

export const GET = withApiHandler(async () => {
  const payload = await checkHealth();
  const status = payload.status === "UP" ? 200 : 503;
  return NextResponse.json(payload, { status });
});
