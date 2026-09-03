import type { DgiResponseDTO } from "@/dto/types";
import { NotFoundError } from "@/lib/errors";
import { prisma } from "@/lib/prisma";
import { validateIfu } from "@/validators/identifiers";

export async function findDgiByIfu(ifu: string): Promise<DgiResponseDTO> {
  const validIfu = validateIfu(ifu);
  const dgi = await prisma.dgi.findUnique({ where: { ifu: validIfu } });

  if (!dgi) {
    throw new NotFoundError("IFU introuvable");
  }

  return {
    ifu: dgi.ifu,
    raisonSociale: dgi.raisonSociale,
    telephone: dgi.telephone,
    email: dgi.email,
    adresse: dgi.adresse,
    nomPromoteur: dgi.nomPromoteur,
    prenomPromoteur: dgi.prenomPromoteur,
  };
}
