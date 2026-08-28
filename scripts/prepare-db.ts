import { PrismaClient } from "@prisma/client";

const prisma = new PrismaClient();

async function main() {
  try {
    const deleted = await prisma.anip.deleteMany();
    console.log(`Table anip vidée (${deleted.count} enregistrement(s)).`);
  } catch {
    console.log("Table anip absente — rien à vider avant migration.");
  }
}

main()
  .catch((error) => {
    console.error(error);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
