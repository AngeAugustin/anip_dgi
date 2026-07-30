import { describe, expect, it } from "vitest";

import { ValidationError } from "@/lib/errors";
import { validateIfu, validateNpi } from "@/validators/identifiers";

describe("validateIfu", () => {
  it("accepte un IFU valide", () => {
    expect(validateIfu("1234567890123")).toBe("1234567890123");
  });

  it.each(["123", "12345678901234", "123456789012A", ""])(
    "rejette un IFU invalide: %s",
    (ifu) => {
      expect(() => validateIfu(ifu)).toThrow(ValidationError);
      expect(() => validateIfu(ifu)).toThrow("Format IFU invalide");
    },
  );
});

describe("validateNpi", () => {
  it("accepte un NPI valide", () => {
    expect(validateNpi("1234567890123456")).toBe("1234567890123456");
  });

  it.each(["123", "12345678901234567", "123456789012345A", ""])(
    "rejette un NPI invalide: %s",
    (npi) => {
      expect(() => validateNpi(npi)).toThrow(ValidationError);
      expect(() => validateNpi(npi)).toThrow("Format NPI invalide");
    },
  );
});
