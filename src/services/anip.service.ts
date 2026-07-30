import type { AnipResponseDTO } from "@/dto/types";
import { NotFoundError } from "@/lib/errors";
import { prisma } from "@/lib/prisma";
import { validateNpi } from "@/validators/identifiers";

export async function findAnipByNpi(npi: string): Promise<AnipResponseDTO> {
  const validNpi = validateNpi(npi);
  const anip = await prisma.anip.findUnique({ where: { npi: validNpi } });

  if (!anip) {
    throw new NotFoundError("NPI introuvable");
  }

  return {
    npi: anip.npi,
    nom: anip.nom,
    prenom: anip.prenom,
    telephone: anip.telephone,
  };
}
