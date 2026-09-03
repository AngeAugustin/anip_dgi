export const openApiDocument = {
  openapi: "3.0.3",
  info: {
    title: "API DGI / ANIP",
    description:
      "API REST de consultation des référentiels DGI (IFU) et ANIP (NPI). Versionnée sous le préfixe `/api/v1`.",
    version: "1.0.0",
  },
  servers: [{ url: "/", description: "Serveur courant" }],
  tags: [
    { name: "DGI" },
    { name: "ANIP" },
    { name: "Health" },
  ],
  paths: {
    "/api/v1/dgi/{ifu}": {
      get: {
        tags: ["DGI"],
        summary: "Rechercher une entreprise par IFU",
        parameters: [
          {
            name: "ifu",
            in: "path",
            required: true,
            schema: { type: "string", pattern: "^\\d{13}$", example: "1234567890123" },
          },
        ],
        responses: {
          "200": {
            description: "Entreprise trouvée",
            content: {
              "application/json": {
                example: {
                  success: true,
                  data: {
                    ifu: "1234567890123",
                    raisonSociale: "EMPLOYEUR_000001",
                    telephone: "0210000001",
                    email: "employeur000001@example.com",
                    adresse: "ADRESSE_000001",
                    nomPromoteur: "PROMOTEUR_NOM_000001",
                    prenomPromoteur: "PROMOTEUR_PRENOM_000001",
                  },
                },
              },
            },
          },
          "400": {
            description: "Format IFU invalide",
            content: {
              "application/json": {
                example: {
                  success: false,
                  error: { code: 400, message: "Format IFU invalide" },
                },
              },
            },
          },
          "404": {
            description: "IFU introuvable",
            content: {
              "application/json": {
                example: {
                  success: false,
                  error: { code: 404, message: "IFU introuvable" },
                },
              },
            },
          },
        },
      },
    },
    "/api/v1/anip/{npi}": {
      get: {
        tags: ["ANIP"],
        summary: "Rechercher une personne par NPI",
        parameters: [
          {
            name: "npi",
            in: "path",
            required: true,
            schema: { type: "string", pattern: "^\\d{10}$", example: "1234567890" },
          },
        ],
        responses: {
          "200": {
            description: "Personne trouvée",
            content: {
              "application/json": {
                example: {
                  success: true,
                  data: {
                    npi: "1234567890",
                    nom: "NOM1",
                    prenom: "PRENOM1",
                    telephone: "0199999999",
                  },
                },
              },
            },
          },
          "400": {
            description: "Format NPI invalide",
            content: {
              "application/json": {
                example: {
                  success: false,
                  error: { code: 400, message: "Format NPI invalide" },
                },
              },
            },
          },
          "404": {
            description: "NPI introuvable",
            content: {
              "application/json": {
                example: {
                  success: false,
                  error: { code: 404, message: "NPI introuvable" },
                },
              },
            },
          },
        },
      },
    },
    "/api/v1/health": {
      get: {
        tags: ["Health"],
        summary: "Vérifier l'état de l'API",
        responses: {
          "200": {
            description: "API opérationnelle",
            content: {
              "application/json": {
                example: {
                  status: "UP",
                  database: "OK",
                  timestamp: "2026-07-20T12:00:00.000Z",
                },
              },
            },
          },
        },
      },
    },
  },
} as const;
