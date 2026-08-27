import { PrismaClient } from "@prisma/client";

import { seedAnip } from "../src/lib/seed-anip";

const prisma = new PrismaClient();

seedAnip(prisma)
  .then(() => {
    console.log("Référentiel ANIP initialisé.");
  })
  .catch((error) => {
    console.error(error);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
