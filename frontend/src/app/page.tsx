"use client";

import { FormEvent, useEffect, useMemo, useState } from "react";
import Link from "next/link";
import { deleteActivity as deleteActivityRequest, getActivity, getEntity, getSales, storeActivity, updateActivityStatus } from "@/../api/api"
import Icon from "@/../components/Icon";
import { useRouter } from "next/navigation";
import { dataCookie, deleteCookie } from "../../utils/cookie";
import Sidebar from "../../components/Sidebar";



type Status = "NOT_VISITED" | "VISITED";
type Segment = "B2G" | "B2B";

type Activity = {
  id: string;
  entity: string;
  type: string;
  segment: Segment;
  region: string;
  date: string;
  status: Status;
  sales: string;
};

type ApiActivity = {
  id: string;
  entity_id: string;
  segment: Segment;
  visit_date: string;
  status: Status;
  sales_name: string | null;
};

type Entity = {
  id: string;
  name: string;
  type: string;
  segment: Segment;
  region: string;
};

type Sales = {
  id: string;
  name: string;
};

type AuthUserData = {
  token: string;
  user: Record<string, unknown>;
};

function formatDate(date: string) {
  return new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "short", year: "numeric" }).format(new Date(`${date}T00:00:00`));
}

function readAuthUserDataCookie(): AuthUserData | null {
  const cookie = dataCookie("userData");
  if (!cookie) return null;

  try {
    const userData: unknown = JSON.parse(cookie);
    if (typeof userData !== "object" || userData === null) return null;

    const data = userData as Record<string, unknown>;
    if (
      typeof data.token !== "string"
      || !data.token
      || typeof data.user !== "object"
      || data.user === null
      || Array.isArray(data.user)
    ) {
      return null;
    }

    return { token: data.token, user: data.user as Record<string, unknown> };
  } catch {
    return null;
  }
}

function hasValidUserDataCookie(): boolean {
  return readAuthUserDataCookie() !== null;
}

async function fetchActivityData() {
  const [activityResponse, entityResponse, salesResponse] = await Promise.all([
    getActivity(),
    getEntity(),
    getSales(),
  ]);
  const activityRows: ApiActivity[] = activityResponse.data;
  const entityRows: Entity[] = entityResponse.data;
  const salesRows: Sales[] = salesResponse.data;
  const entitiesById = new Map(entityRows.map((entity) => [entity.id, entity]));

  return {
    entities: entityRows,
    sales: salesRows,
    activities: activityRows.map((activity) => {
      const entity = entitiesById.get(activity.entity_id);
      return {
        id: activity.id,
        entity: entity?.name ?? activity.entity_id,
        type: entity?.type ?? "Entitas",
        segment: activity.segment,
        region: entity?.region ?? "-",
        date: activity.visit_date.slice(0, 10),
        status: activity.status,
        sales: activity.sales_name ?? "-",
      };
    }),
  };
}

export default function Home() {
  const [activities, setActivities] = useState<Activity[]>([]);
  const [entities, setEntities] = useState<Entity[]>([]);
  const [sales, setSales] = useState<Sales[]>([]);
  const [search, setSearch] = useState("");
  const [segment, setSegment] = useState("ALL");
  const [status, setStatus] = useState("ALL");
  const [from, setFrom] = useState("");
  const [to, setTo] = useState("");
  const [modalOpen, setModalOpen] = useState(false);
  const [error, setError] = useState("");
  const [statusError, setStatusError] = useState("");
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isUpdatingStatus, setIsUpdatingStatus] = useState(false);
  const [deletingActivityId, setDeletingActivityId] = useState<string | null>(null);
  const [profile, setProfile] = useState<{ name: string; role: string } | null>(null);
  const router = useRouter();

  //------------------- Fungsi untuk fetch data dari API --------------------
  useEffect(() => {
    fetchActivityData()
      .then(({ activities: activityData, entities: entityData, sales: salesData }) => {
        setActivities(activityData);
        setEntities(entityData);
        setSales(salesData);
      })
      .catch((cause: unknown) => {
        console.error("Failed to fetch visit data", cause);
      });
  }, []);

  useEffect(() => {
    const userData = readAuthUserDataCookie();
    if (!userData) {
      deleteCookie("userData");
      return;
    }

    const name = [
      userData.user.name,
      userData.user.username,
      userData.user.email,
    ].find((value): value is string => typeof value === "string" && value.trim().length > 0);

    if (name) {
      setProfile({
        name,
        role: typeof userData.user.role === "string" ? userData.user.role : "Admin",
      });
    } else {
      deleteCookie("userData");
    }
  }, []);


  //------------------- Fungsi Filter -------------------- (TUGAS NO 02)
  const filtered = useMemo(() => activities.filter((item) => {
    const matchesSearch = item.entity.toLowerCase().includes(search.toLowerCase());
    const matchesSegment = segment === "ALL" || item.segment === segment;
    const matchesStatus = status === "ALL" || item.status === status;
    const matchesFrom = !from || item.date >= from;
    const matchesTo = !to || item.date <= to;
    return matchesSearch && matchesSegment && matchesStatus && matchesFrom && matchesTo;
  }), [activities, search, segment, status, from, to]);

  const visited = activities.filter((item) => item.status === "VISITED").length;
  const notVisited = activities.length - visited;
  const salesLength = sales.length;

  function resetFilters() {
    setSearch("");
    setSegment("ALL");
    setStatus("ALL");
    setFrom("");
    setTo("");
  }

  function openAddActivity() {
    if (!hasValidUserDataCookie()) {
      deleteCookie("userData");
      router.push("/login");
      return;
    }

    setError("");
    setModalOpen(true);
  }

// fungsi untuk tampilan bar Visited atau Not Visited
  async function updateStatus(activity: Activity) {
    if (!hasValidUserDataCookie()) {
      deleteCookie("userData");
      router.push("/login");
      return;
    }

    const nextStatus = activity.status === "VISITED" ? "NOT_VISITED" : "VISITED";

    setStatusError("");
    setIsUpdatingStatus(true);
    try {
      await updateActivityStatus(activity.id, nextStatus);
      setActivities((items) => items.map((item) => item.id === activity.id ? { ...item, status: nextStatus } : item));
      router.push("/");
    } catch (cause) {
      console.error("Failed to update visit status", cause);
      setStatusError("Status kunjungan gagal diperbarui. Silakan coba lagi.");
    } finally {
      setIsUpdatingStatus(false);
    }
  }

  async function deleteActivity(activity: Activity) {
    if (!hasValidUserDataCookie()) {
      deleteCookie("userData");
      router.push("/login");
      return;
    }

    if (!window.confirm(`Hapus rencana kunjungan untuk ${activity.entity}?`)) return;

    setStatusError("");
    setDeletingActivityId(activity.id);
    try {
      await deleteActivityRequest(activity.id);
      setActivities((items) => items.filter((item) => item.id !== activity.id));
    } catch (cause) {
      console.error("Failed to delete visit plan", cause);
      setStatusError("Rencana kunjungan gagal dihapus. Silakan coba lagi.");
    } finally {
      setDeletingActivityId(null);
    }
  }


  // --------------- Fungsi untuk menambahkan rencana kunjungan baru ---------------
  async function addActivity(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    if (!hasValidUserDataCookie()) {
      deleteCookie("userData");
      setModalOpen(false);
      router.push("/login");
      return;
    }

    const formElement = event.currentTarget;
    const form = new FormData(formElement);
    const entityId = form.get("entity");
    const date = form.get("date");
    const salesId = form.get("sales");
    const entity = entities.find((item) => item.id === entityId);

    if (!entity || typeof date !== "string" || !date || typeof salesId !== "string" || !sales.some((item) => item.id === salesId)) {
      setError("Entitas, tanggal, dan sales terdaftar wajib dipilih.");
      return;
    }

    setIsSubmitting(true);
    setError("");
    try {
      await storeActivity({
        entity_id: entity.id,
        sales_id: salesId,
        segment: entity.segment,
        visit_date: date,
        status: "NOT_VISITED",
      });

      const { activities: activityData, entities: entityData, sales: salesData } = await fetchActivityData();
      setActivities(activityData);
      setEntities(entityData);
      setSales(salesData);
      setModalOpen(false);
      formElement.reset();
    } catch (cause) {
      console.error("Failed to create visit plan", cause);
      setError("Rencana kunjungan gagal disimpan. Silakan coba lagi.");
    } finally {
      setIsSubmitting(false);
    }
  }

  return (
    <div className="app-shell">
      <Sidebar></Sidebar>

      <main className="main">
        <header className="topbar">
          <div>
            <p className="eyebrow">Senin, 14 Desember 2026</p>
            <h1>Ringkasan kunjungan</h1>
          </div>
          <div className="topbar-actions">
            <button className="icon-button" aria-label="Notifikasi"><Icon name="bell"/></button>
            {profile ? (
              <div className="profile">
                <div className="avatar">{profile.name.split(/\s+/).slice(0, 2).map((part) => part[0]).join("").toUpperCase()}</div>
                <div><strong>{profile.name}</strong><span>{profile.role}</span></div>
              </div>
            ) : (
              <button className="primary-button" onClick={() => router.push("/login")}>Login</button>
            )}
          </div>
        </header>

        <section className="content">
          <div className="summary-grid">
            <article className="summary-card blue">
              <div className="summary-icon"><Icon name="calendar" size={20}/></div>
              <div><span>Total rencana</span><strong>{activities.length}</strong><small>Kunjungan terdaftar</small></div>
            </article>
            <article className="summary-card green">
              <div className="summary-icon"><Icon name="calendar" size={20}/></div>
              <div><span>Sudah dikunjungi</span><strong>{visited}</strong><small>{activities.length ? Math.round(visited / activities.length * 100) : 0}% dari total</small></div>
            </article>
            <article className="summary-card amber">
              <div className="summary-icon"><Icon name="calendar" size={20}/></div>
              <div><span>Belum dikunjungi</span><strong>{notVisited}</strong><small>Perlu tindak lanjut</small></div>
            </article>
            <article className="summary-card purple">
              <div className="summary-icon"><Icon name="users" size={20}/></div>
              <div><span>sales aktif</span><strong>{salesLength}</strong><small>Tim lapangan</small></div>
            </article>
          </div>

          <section className="table-card">
            <div className="table-heading">
              <div><h2>Daftar kunjungan</h2><p>{filtered.length} rencana kunjungan ditemukan</p></div>
              <button className="primary-button" onClick={openAddActivity}><Icon name="plus" size={17}/>Tambah rencana</button>
            </div>
            {statusError && <p className="form-error" role="alert">{statusError}</p>}

            <div className="filters">
              <label className="search-box">
                <Icon name="search" size={17}/>
                <input value={search} onChange={(event) => setSearch(event.target.value)} placeholder="Cari nama entitas"/>
              </label>
              <select value={segment} onChange={(event) => setSegment(event.target.value)} aria-label="Filter segmen">
                <option value="ALL">Semua segmen</option><option value="B2G">B2G</option><option value="B2B">B2B</option>
              </select>
              <select value={status} onChange={(event) => setStatus(event.target.value)} aria-label="Filter status">
                <option value="ALL">Semua status</option><option value="VISITED">Visited</option><option value="NOT_VISITED">Not visited</option>
              </select>
              <div className="date-filter"><input type="date" value={from} onChange={(event) => setFrom(event.target.value)} aria-label="Tanggal mulai"/><span>-</span><input type="date" value={to} onChange={(event) => setTo(event.target.value)} aria-label="Tanggal akhir"/></div>
              {(search || segment !== "ALL" || status !== "ALL" || from || to) && <button className="reset-button" onClick={resetFilters}>Reset</button>}
            </div>

            <div className="table-wrap">
              {filtered.length ? (
                <table>
                  <thead><tr><th>Entitas</th><th>Segmen</th><th>Wilayah</th><th>Tanggal kunjungan</th><th>Sales</th><th>Status</th><th></th></tr></thead>
                  <tbody>
                    {filtered.map((item) => (
                      <tr key={item.id}>
                        <td><div className="entity-cell"><div className="entity-avatar">{item.entity.charAt(0)}</div><div><strong>{item.entity}</strong><span>{item.type}</span></div></div></td>
                        <td><span className={`segment-tag ${item.segment.toLowerCase()}`}>{item.segment}</span></td>
                        <td>{item.region}</td>
                        <td>{formatDate(item.date)}</td>
                        <td><div className="sales-cell"><div className="mini-avatar">{item.sales.split(" ").map((n) => n[0]).join("")}</div>{item.sales}</div></td>
                        <td><button className={`status-tag ${item.status === "VISITED" ? "visited" : "pending"}`} onClick={() => updateStatus(item)} disabled={isUpdatingStatus} title="Ubah status"><span></span>{item.status === "VISITED" ? "Visited" : "Not visited"}</button></td>
                        <td><button className="primary-button" onClick={() => deleteActivity(item)} disabled={deletingActivityId === item.id} aria-label={`Hapus kunjungan ${item.entity}`}>{deletingActivityId === item.id ? "Menghapus..." : "Delete"}</button></td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              ) : (
                <div className="empty-state"><div className="empty-icon"><Icon name="search" size={24}/></div><strong>Tidak ada kunjungan ditemukan</strong><p>Coba ubah kata pencarian atau filter yang digunakan.</p><button onClick={resetFilters}>Hapus semua filter</button></div>
              )}
            </div>
          </section>
        </section>
      </main>

      {modalOpen && (
        <div className="modal-backdrop" role="presentation" onMouseDown={(event) => { if (event.target === event.currentTarget) setModalOpen(false); }}>
          <div className="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            <div className="modal-heading"><div><p>Rencana baru</p><h2 id="modal-title">Tambah kunjungan</h2></div><button onClick={() => setModalOpen(false)} aria-label="Tutup">×</button></div>
            <form onSubmit={addActivity}>
              <label>Entitas<select name="entity" defaultValue=""><option value="" disabled>Pilih entitas</option>{entities.map((entity) => <option value={entity.id} key={entity.id}>{entity.name} · {entity.type}</option>)}</select></label>
              <label>Tanggal kunjungan<input name="date" type="date"/></label>
              <label>Nama sales<select name="sales" defaultValue=""><option value="" disabled>Pilih sales</option>{sales.map((item) => <option value={item.id} key={item.id}>{item.name}</option>)}</select></label>
              {error && <p className="form-error">{error}</p>}
              <div className="modal-actions"><button type="button" className="secondary-button" onClick={() => setModalOpen(false)}>Batal</button><button type="submit" className="primary-button" disabled={isSubmitting}>{isSubmitting ? "Menyimpan..." : "Simpan rencana"}</button></div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
