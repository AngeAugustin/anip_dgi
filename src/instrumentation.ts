export async function register() {
  if (process.env.NEXT_RUNTIME === "nodejs") {
    const { ensureAnipSeed } = await import("@/lib/seed-anip");
    await ensureAnipSeed();
  }
}
