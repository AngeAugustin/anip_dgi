export type DgiResponseDTO = {
  ifu: string;
  raisonSociale: string;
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
