"use client";

import { useEffect, useMemo, useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { getSales } from "@/../api/api";
import Icon from "@/../components/Icon";
import Sidebar from "./Sidebar";
import { authToken, deleteCookie } from "../utils/cookie";

type SalesRecord = {
  id: string;
  name: string;
  role?: string | null;
};

function initials(name: string) {
  return name
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part[0] ?? "")
    .join("")
    .toUpperCase();
}

export default function Sales() {
  const router = useRouter();
  const [sales, setSales] = useState<SalesRecord[]>([]);
  const [search, setSearch] = useState("");
  const [isLoading, setIsLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    if (!authToken()) {
      deleteCookie("userData");
      router.replace("/login");
      return;
    }

    getSales()
      .then((response) => {
        if (!Array.isArray(response.data)) {
          throw new Error("Respons API sales tidak berbentuk daftar.");
        }

        const salesOnly = (response.data as SalesRecord[]).filter(
          (person) => !person.role || person.role.trim().toLowerCase() === "sales",
        );
        setSales(salesOnly);
      })
      .catch((cause: unknown) => {
        console.error("Failed to fetch sales", cause);
        setError("Data sales gagal dimuat. Silakan coba lagi.");
      })
      .finally(() => setIsLoading(false));
  }, [router]);

  const filteredSales = useMemo(() => {
    const query = search.trim().toLowerCase();
    return sales.filter((person) =>
      `${person.name} ${person.id}`.toLowerCase().includes(query),
    );
  }, [sales, search]);

  return (
    <div className="app-shell">
      <Sidebar></Sidebar>

      <main className="main">
        <header className="topbar">
          <div>
            <p className="eyebrow">Tim lapangan VisitFlow</p>
            <h1>Data sales</h1>
          </div>
          <Link href="/" className="sales-back-link">Kembali ke beranda</Link>
        </header>

        <section className="content">
          <div className="summary-grid sales-summary-grid">
            <article className="summary-card blue">
              <div className="summary-icon"><Icon name="users" size={20}/></div>
              <div>
                <span>Total sales</span>
                <strong>{sales.length}</strong>
                <small>Anggota tim sales</small>
              </div>
            </article>
          </div>

          <section className="table-card">
            <div className="table-heading">
              <div>
                <h2>Daftar sales</h2>
                <p>Hanya anggota dengan role sales yang ditampilkan</p>
              </div>
            </div>

            <div className="filters">
              <label className="search-box sales-search">
                <Icon name="search" size={17}/>
                <input
                  value={search}
                  onChange={(event) => setSearch(event.target.value)}
                  placeholder="Cari nama atau ID sales"
                  aria-label="Cari nama atau ID sales"
                />
              </label>
              <span className="sales-result-count">{filteredSales.length} sales</span>
            </div>

            <div className="table-wrap">
              {isLoading ? (
                <div className="sales-message" role="status">Memuat data sales...</div>
              ) : error ? (
                <div className="sales-message sales-error" role="alert">{error}</div>
              ) : filteredSales.length > 0 ? (
                <table>
                  <thead>
                    <tr><th>Nama sales</th><th>ID sales</th><th>Role</th></tr>
                  </thead>
                  <tbody>
                    {filteredSales.map((person) => (
                      <tr key={person.id}>
                        <td>
                          <div className="entity-cell">
                            <div className="entity-avatar">{initials(person.name)}</div>
                            <div><strong>{person.name}</strong><span>Anggota tim lapangan</span></div>
                          </div>
                        </td>
                        <td>{person.id}</td>
                        <td><span className="sales-role-badge">Sales</span></td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              ) : (
                <div className="empty-state">
                  <div className="empty-icon"><Icon name="search" size={24}/></div>
                  <strong>{sales.length ? "Sales tidak ditemukan" : "Belum ada data sales"}</strong>
                  <p>{sales.length ? "Coba kata pencarian lain." : "Data sales akan tampil setelah tersedia dari API."}</p>
                  {search && <button onClick={() => setSearch("")}>Hapus pencarian</button>}
                </div>
              )}
            </div>
          </section>
        </section>
      </main>
    </div>
  );
}