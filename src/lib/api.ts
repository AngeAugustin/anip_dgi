import { NextResponse } from "next/server";

import { ApiError } from "@/lib/errors";
import { logApiRequest } from "@/lib/logger";

export function successResponse<T>(data: T, status = 200) {
  return NextResponse.json({ success: true, data }, { status });
}

export function errorResponse(code: number, message: string) {
  return NextResponse.json(
    {
      success: false,
      error: { code, message },
    },
    { status: code },
  );
}

type RouteHandler = (
  request: Request,
  context: { params: Promise<Record<string, string>> },
) => Promise<NextResponse>;

export function withApiHandler(handler: RouteHandler): RouteHandler {
  return async (request, context) => {
    const startedAt = performance.now();
    let statusCode = 500;
    let exception: string | null = null;

    try {
      const response = await handler(request, context);
      statusCode = response.status;
      return response;
    } catch (error) {
      if (error instanceof ApiError) {
        statusCode = error.statusCode;
        exception = `${error.name}: ${error.message}`;
        return errorResponse(error.statusCode, error.message);
      }

      exception =
        error instanceof Error
          ? `${error.name}: ${error.message}`
          : "Unknown error";

      console.error("Unhandled API error", error);
      return errorResponse(500, "Une erreur interne est survenue");
    } finally {
      logApiRequest({
        date: new Date().toISOString(),
        ip:
          request.headers.get("x-forwarded-for")?.split(",")[0]?.trim() ??
          request.headers.get("x-real-ip") ??
          null,
        method: request.method,
        uri: new URL(request.url).pathname,
        executionTimeMs: Math.round((performance.now() - startedAt) * 100) / 100,
        httpCode: statusCode,
        exception,
      });
    }
  };
}
