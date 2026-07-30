import { NextResponse } from "next/server";

import { successResponse, withApiHandler } from "@/lib/api";
import { findDgiByIfu } from "@/services/dgi.service";

export const GET = withApiHandler(async (_request, context) => {
  const { ifu } = await context.params;
  const data = await findDgiByIfu(ifu);
  return successResponse(data);
});

export function OPTIONS() {
  return new NextResponse(null, { status: 204 });
}
