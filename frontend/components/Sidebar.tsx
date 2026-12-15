"use client";

import { type MouseEvent } from "react";
import Link from "next/link";
import Icon from "@/../components/Icon";
import { useRouter } from "next/navigation";
import { dataCookie, deleteCookie } from "../utils/cookie";

const Sidebar = () => {
    const router = useRouter();

    function handleProtectedNavigation(event: MouseEvent<HTMLAnchorElement>) {
        const cookie = dataCookie("userData");
        let isAuthenticated = false;

        if (cookie) {
            try {
                const userData: unknown = JSON.parse(cookie);
                if (typeof userData === "object" && userData !== null && !Array.isArray(userData)) {
                    const data = userData as Record<string, unknown>;
                    isAuthenticated = typeof data.token === "string"
                        && data.token.length > 0
                        && typeof data.user === "object"
                        && data.user !== null
                        && !Array.isArray(data.user);
                }
            } catch {
                isAuthenticated = false;
            }
        }

        if (!isAuthenticated) {
            event.preventDefault();
            deleteCookie("userData");
            router.push("/login");
        }
    }

    return (
        <aside className="sidebar">
        <div className="brand">
          <div className="brand-mark"><span>V</span></div>
          <span>Visit<span>Flow</span></span>
        </div>
        <nav className="nav-list" aria-label="Navigasi utama">
          <Link className="nav-item" href="/"><Icon name="grid"/><span>Beranda</span></Link>
          <Link className="nav-item" href="/entitas" onClick={handleProtectedNavigation}><Icon name="building"/><span>Entitas</span></Link>
          <Link className="nav-item" href="/sales" onClick={handleProtectedNavigation}><Icon name="users"/><span>Sales</span></Link>
        </nav>
      </aside>
    )
}

export default Sidebar