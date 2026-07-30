import { NextResponse } from "next/server";

import { successResponse, withApiHandler } from "@/lib/api";
import { findAnipByNpi } from "@/services/anip.service";

export const GET = withApiHandler(async (_request, context) => {
  const { npi } = await context.params;
  const data = await findAnipByNpi(npi);
  return successResponse(data);
});

export function OPTIONS() {
  return new NextResponse(null, { status: 204 });
}
