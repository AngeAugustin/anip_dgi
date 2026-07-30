import { PrismaClient } from "@prisma/client";

const prisma = new PrismaClient();

const dgiRecords = [
  ["1234567890123", "SOCIETE ABC SARL"],
  ["9876543210987", "ETS DUP"],
  ["1111222233334", "GROUPE BENIN SERVICES SA"],
  ["5555666677778", "ENTREPRISE KOFFI ET FILS"],
  ["4444333322221", "TECHNOLOGIES NUMERIQUES SARL"],
  ["6666777788889", "COMMERCE GENERAL ADEGBITE"],
  ["7777888899990", "AGRO INDUSTRIE DU SUD"],
  ["8888999900001", "BATIMENTS ET TRAVAUX PUBLICS SA"],
  ["1212121212121", "PHARMACIE CENTRALE"],
  ["3434343434343", "HOTEL PLAGE DOR"],
] as const;

const anipRecords = [
  ["1234567890123456", "AHOUANVOEBLA", "Jean", "0199999999"],
  ["9876543210987654", "KOUASSI", "Paul", "0155555555"],
  ["1122334455667788", "DOSSOU", "Marie", "0166666666"],
  ["2233445566778899", "GBAGUIDI", "Pierre", "0177777777"],
  ["3344556677889900", "HOUNKPATIN", "Amina", "0188888888"],
  ["4455667788990011", "TOSSA", "Eric", "0144444444"],
  ["5566778899001122", "ZINSOU", "Claire", "0133333333"],
  ["6677889900112233", "AGBO", "Serge", "0122222222"],
  ["7788990011223344", "FADONOUGBO", "Lucie", "0111111111"],
  ["8899001122334455", "SOGLO", "Martin", "0101010101"],
] as const;

async function main() {
  for (const [ifu, raisonSociale] of dgiRecords) {
    await prisma.dgi.upsert({
      where: { ifu },
      update: { raisonSociale },
      create: { ifu, raisonSociale },
    });
  }

  for (const [npi, nom, prenom, telephone] of anipRecords) {
    await prisma.anip.upsert({
      where: { npi },
      update: { nom, prenom, telephone },
      create: { npi, nom, prenom, telephone },
    });
  }

  console.log("Référentiels DGI et ANIP initialisés.");
}

main()
  .catch((error) => {
    console.error(error);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
