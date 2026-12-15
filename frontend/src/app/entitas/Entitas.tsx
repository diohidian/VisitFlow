"use client";

import { useEffect, useMemo, useState } from "react";
import Link from "next/link";
import { getEntity } from "@/../api/api";
import Icon from "@/../components/Icon";

type Entity = {
  id: string;
  name: string;
  type: string;
  segment: "B2G" | "B2B";
  region: string;
  is_active?: boolean | number;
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

export default function Entitas() {
  const [entities, setEntities] = useState<Entity[]>([]);
  const [search, setSearch] = useState("");
  const [segment, setSegment] = useState("ALL");
  const [isLoading, setIsLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    getEntity()
      .then((response) => {
        if (!Array.isArray(response.data)) {
          throw new Error("Respons API entitas tidak berbentuk daftar.");
        }
        setEntities(response.data as Entity[]);
      })
      .catch((cause: unknown) => {
        console.error("Failed to fetch entities", cause);
        setError("Data entitas gagal dimuat. Silakan coba lagi.");
      })
      .finally(() => setIsLoading(false));
  }, []);

  const filteredEntities = useMemo(() => {
    const query = search.trim().toLowerCase();
    return entities.filter((entity) => {
      const matchesSearch = `${entity.name} ${entity.type} ${entity.region} ${entity.id}`
        .toLowerCase()
        .includes(query);
      const matchesSegment = segment === "ALL" || entity.segment === segment;
      return matchesSearch && matchesSegment;
    });
  }, [entities, search, segment]);

  const b2gCount = entities.filter((entity) => entity.segment === "B2G").length;
  const b2bCount = entities.filter((entity) => entity.segment === "B2B").length;

  return (
    <div className="app-shell">
      <aside className="sidebar">
        <div className="brand">
          <div className="brand-mark"><span>V</span></div>
          <span>Visit<span>Flow</span></span>
        </div>
        <nav className="nav-list" aria-label="Navigasi utama">
          <Link className="nav-item" href="/"><Icon name="grid"/><span>Beranda</span></Link>
          <Link className="nav-item active" href="/entitas"><Icon name="building"/><span>Entitas</span></Link>
          <Link className="nav-item" href="/sales"><Icon name="users"/><span>Sales</span></Link>
        </nav>
        <button className="nav-item settings"><Icon name="settings"/><span>Pengaturan</span></button>
      </aside>

      <main className="main">
        <header className="topbar">
          <div>
            <p className="eyebrow">Master data VisitFlow</p>
            <h1>Data entitas</h1>
          </div>
          <Link href="/" className="sales-back-link">Kembali ke beranda</Link>
        </header>

        <section className="content">
          <div className="summary-grid entity-summary-grid">
            <article className="summary-card blue">
              <div className="summary-icon"><Icon name="building" size={20}/></div>
              <div><span>Total entitas</span><strong>{entities.length}</strong><small>Terdaftar di master data</small></div>
            </article>
            <article className="summary-card green">
              <div className="summary-icon"><Icon name="building" size={20}/></div>
              <div><span>Segmen B2G</span><strong>{b2gCount}</strong><small>Instansi pemerintah</small></div>
            </article>
            <article className="summary-card purple">
              <div className="summary-icon"><Icon name="building" size={20}/></div>
              <div><span>Segmen B2B</span><strong>{b2bCount}</strong><small>Perusahaan</small></div>
            </article>
          </div>

          <section className="table-card">
            <div className="table-heading">
              <div>
                <h2>Daftar entitas</h2>
                <p>{filteredEntities.length} entitas ditemukan</p>
              </div>
            </div>

            <div className="filters">
              <label className="search-box entity-search">
                <Icon name="search" size={17}/>
                <input
                  value={search}
                  onChange={(event) => setSearch(event.target.value)}
                  placeholder="Cari nama, jenis, wilayah, atau ID"
                  aria-label="Cari entitas"
                />
              </label>
              <select value={segment} onChange={(event) => setSegment(event.target.value)} aria-label="Filter segmen">
                <option value="ALL">Semua segmen</option>
                <option value="B2G">B2G</option>
                <option value="B2B">B2B</option>
              </select>
              <span className="sales-result-count">{filteredEntities.length} entitas</span>
            </div>

            <div className="table-wrap">
              {isLoading ? (
                <div className="sales-message" role="status">Memuat data entitas...</div>
              ) : error ? (
                <div className="sales-message sales-error" role="alert">{error}</div>
              ) : filteredEntities.length > 0 ? (
                <table>
                  <thead>
                    <tr><th>Nama entitas</th><th>Segmen</th><th>Wilayah</th><th>Status</th></tr>
                  </thead>
                  <tbody>
                    {filteredEntities.map((entity) => {
                      const isActive = entity.is_active == null ? true : Boolean(entity.is_active);
                      return (
                        <tr key={entity.id}>
                          <td>
                            <div className="entity-cell">
                              <div className="entity-avatar">{initials(entity.name)}</div>
                              <div><strong>{entity.name}</strong><span>{entity.type} · {entity.id}</span></div>
                            </div>
                          </td>
                          <td><span className={`segment-tag ${entity.segment.toLowerCase()}`}>{entity.segment}</span></td>
                          <td>{entity.region}</td>
                          <td><span className={`entity-status ${isActive ? "active" : "inactive"}`}>{isActive ? "Aktif" : "Nonaktif"}</span></td>
                        </tr>
                      );
                    })}
                  </tbody>
                </table>
              ) : (
                <div className="empty-state">
                  <div className="empty-icon"><Icon name="search" size={24}/></div>
                  <strong>{entities.length ? "Entitas tidak ditemukan" : "Belum ada data entitas"}</strong>
                  <p>{entities.length ? "Coba ubah kata pencarian atau filter segmen." : "Data entitas akan tampil setelah tersedia dari API."}</p>
                  {(search || segment !== "ALL") && (
                    <button onClick={() => { setSearch(""); setSegment("ALL"); }}>Hapus filter</button>
                  )}
                </div>
              )}
            </div>
          </section>
        </section>
      </main>
    </div>
  );
}