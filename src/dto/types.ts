export type DgiResponseDTO = {
  ifu: string;
  raisonSociale: string;
  telephone: string;
  email: string;
  adresse: string;
  nomPromoteur: string;
  prenomPromoteur: string;
};

export type AnipResponseDTO = {
  npi: string;
  nom: string;
  prenom: string;
  telephone: string;
};

export type HealthResponseDTO = {
  status: "UP" | "DOWN";
  database: "OK" | "KO";
  timestamp: string;
};
