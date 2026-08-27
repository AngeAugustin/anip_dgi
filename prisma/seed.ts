import { PrismaClient } from "@prisma/client";

import { dgiRecords } from "../src/data/referentials";
import { seedAnip } from "../src/lib/seed-anip";

const prisma = new PrismaClient();

async function main() {
  await seedAnip(prisma);

  for (const [ifu, raisonSociale] of dgiRecords) {
    await prisma.dgi.upsert({
      where: { ifu },
      update: { raisonSociale },
      create: { ifu, raisonSociale },
    });
  }

  console.log("Référentiels ANIP et DGI initialisés.");
}

main()
  .catch((error) => {
    console.error(error);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
