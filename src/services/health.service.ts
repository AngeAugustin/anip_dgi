import type { HealthResponseDTO } from "@/dto/types";
import { prisma } from "@/lib/prisma";

export async function checkHealth(): Promise<HealthResponseDTO> {
  let database: "OK" | "KO" = "KO";

  try {
    await prisma.$queryRaw`SELECT 1`;
    database = "OK";
  } catch {
    database = "KO";
  }

  return {
    status: database === "OK" ? "UP" : "DOWN",
    database,
    timestamp: new Date().toISOString(),
  };
}
