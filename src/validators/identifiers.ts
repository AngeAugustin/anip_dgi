import { z } from "zod";

import { ValidationError } from "@/lib/errors";

const ifuSchema = z
  .string()
  .regex(/^\d{13}$/, "Format IFU invalide");

const npiSchema = z
  .string()
  .regex(/^\d{16}$/, "Format NPI invalide");

export function validateIfu(ifu: string): string {
  const result = ifuSchema.safeParse(ifu);
  if (!result.success) {
    throw new ValidationError("Format IFU invalide");
  }
  return result.data;
}

export function validateNpi(npi: string): string {
  const result = npiSchema.safeParse(npi);
  if (!result.success) {
    throw new ValidationError("Format NPI invalide");
  }
  return result.data;
}
