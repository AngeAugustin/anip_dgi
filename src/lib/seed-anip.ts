import type { PrismaClient } from "@prisma/client";

import { anipRecords } from "@/data/referentials";
import { prisma } from "@/lib/prisma";

export async function seedAnip(client: PrismaClient = prisma): Promise<void> {
  for (const [npi, nom, prenom, telephone] of anipRecords) {
    await client.anip.upsert({
      where: { npi },
      update: { nom, prenom, telephone },
      create: { npi, nom, prenom, telephone },
    });
  }
}

let anipSeedPromise: Promise<void> | undefined;

export async function ensureAnipSeed(): Promise<void> {
  if (!anipSeedPromise) {
    anipSeedPromise = seedAnip().catch((error) => {
      anipSeedPromise = undefined;
      throw error;
    });
  }

  return anipSeedPromise;
}
