import { PrismaClient } from "@prisma/client";

const prisma = new PrismaClient();

async function main() {
  try {
    const deletedAnip = await prisma.anip.deleteMany();
    console.log(`Table anip vidée (${deletedAnip.count} enregistrement(s)).`);
  } catch {
    console.log("Table anip absente — rien à vider avant migration.");
  }

  try {
    const deletedDgi = await prisma.dgi.deleteMany();
    console.log(`Table dgi vidée (${deletedDgi.count} enregistrement(s)).`);
  } catch {
    console.log("Table dgi absente — rien à vider avant migration.");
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
