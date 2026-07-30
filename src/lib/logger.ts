export type ApiLogPayload = {
  date: string;
  ip: string | null;
  method: string;
  uri: string;
  executionTimeMs: number;
  httpCode: number;
  exception: string | null;
};

export function logApiRequest(payload: ApiLogPayload): void {
  console.info("API request", payload);
}
