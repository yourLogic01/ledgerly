const rupiah = new Intl.NumberFormat("id-ID", {
  minimumFractionDigits: 0,
  maximumFractionDigits: 0,
});

/** 5000000 -> "5.000.000" */
export function formatAmount(value: number | null | undefined, dashOnZero = true): string {
  const n = Number(value ?? 0);

  if (n === 0 && dashOnZero) return "0";

  return rupiah.format(n);
}

/** "2022-01-10" -> "10 Jan 2022" */
export function formatDate(value: string | null | undefined): string {
  if (!value) return "—";

  // T00:00:00 mencegah string dibaca sebagai UTC, yang menggeser tanggal mundur sehari.
  return new Date(`${value}T00:00:00`).toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  });
}

/** "2022-01" -> "Jan 2022" */
export function formatMonth(value: string): string {
  return new Date(`${value}-01T00:00:00`).toLocaleDateString("id-ID", {
    month: "short",
    year: "numeric",
  });
}

/** "2022-02" -> { from: "2022-02-01", to: "2022-02-28" } */
export function monthRange(period: string): { from: string; to: string } {
  const [year, month] = period.split("-").map(Number);

  // Hari ke-0 bulan berikutnya = hari terakhir bulan ini.
  const lastDay = new Date(year!, month!, 0).getDate();

  return {
    from: `${period}-01`,
    to: `${period}-${String(lastDay).padStart(2, "0")}`,
  };
}
