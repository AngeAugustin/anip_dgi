import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "API DGI / ANIP",
  description: "API REST de consultation des référentiels DGI et ANIP",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="fr">
      <body className="min-h-full flex flex-col antialiased">{children}</body>
    </html>
  );
}
