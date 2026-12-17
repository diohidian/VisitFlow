"use client";

import { useState } from "react";
import type { FormEvent } from "react";
import axios from "axios";
import { loginAdmin } from "@/../api/api";
import { storeCookie } from "../utils/cookie";
import { useRouter } from "next/navigation";
export default function Login() {
  const [showPassword, setShowPassword] = useState(false);
  const [notice, setNotice] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  const router = useRouter();

  const handleSubmit = async (e: FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    try {
      const res = await loginAdmin({ email, password }); // login, bukan LoginPage
      if (res.status === 200) {
        
        alert("Login Berhasil!");
        storeCookie("userData", JSON.stringify(res.data));

        setTimeout(() => {
          router.push("/");
        }, 1000);
      }
    } catch (err) {
      console.error("Login failed:", err);
      if (axios.isAxiosError<{ message?: string; errors?: Record<string, string[]> }>(err)) {
        const responseData = err.response?.data;
        setNotice(
          responseData?.errors?.email?.[0]
            ?? responseData?.message
            ?? "Login gagal. Silakan periksa email dan kata sandi Anda.",
        );
      } else {
        setNotice("Login gagal. Silakan periksa koneksi dan coba lagi.");
      }
    }
  };


  return (
    <main className="login-page">
      <div className="login-layout">
        <section className="login-intro">
          <a className="login-brand" href="/" aria-label="VisitFlow beranda">
            <span className="login-brand-mark">V</span>
            <span>Visit<span>Flow</span></span>
          </a>

          <div className="login-copy">
            <span className="login-kicker">MANAJEMEN KUNJUNGAN</span>
            <h1>Setiap kunjungan,<br />lebih terarah.</h1>
            <p>
              Pantau rencana kunjungan tim dan kelola aktivitas lapangan dalam
              satu tempat.
            </p>
          </div>

          <div className="login-visual" aria-hidden="true">
            <div className="visual-orbit orbit-one" />
            <div className="visual-orbit orbit-two" />
            <div className="visual-card">
              <div className="visual-card-top">
                <span className="visual-dot" />
                <span className="visual-line" />
                <span className="visual-menu">···</span>
              </div>
              <div className="visual-title-line" />
              <div className="visual-info-row">
                <span className="visual-avatar">DK</span>
                <span className="visual-info-line" />
                <span className="visual-status">VISITED</span>
              </div>
              <div className="visual-info-row">
                <span className="visual-avatar avatar-light">AP</span>
                <span className="visual-info-line short-line" />
                <span className="visual-status status-light">PLANNED</span>
              </div>
            </div>
            <div className="visual-badge"><span>✓</span> Aktivitas terpantau</div>
          </div>

          <p className="login-footer">VisitFlow · Kelola dengan lebih mudah</p>
        </section>

        <section className="login-form-panel">
          <div className="login-form-content">
            <div className="mobile-login-brand">
              <span className="login-brand-mark">V</span>
              <span>Visit<span>Flow</span></span>
            </div>
            <span className="login-welcome">SELAMAT DATANG KEMBALI</span>
            <h2>Masuk ke akun Anda</h2>
            <p className="login-subtitle">Masukkan email dan kata sandi untuk melanjutkan.</p>

            <form className="login-form" onSubmit={handleSubmit}>
              <label htmlFor="login-email">Email</label>
              <input
                id="login-email"
                name="email"
                type="email"
                placeholder="nama@perusahaan.com"
                autoComplete="email"
                onChange={(e) => setEmail(e.target.value)}
                required
              />

              <div className="password-label-row">
                <label htmlFor="login-password">Kata sandi</label>
                <button className="forgot-password" type="button">Lupa kata sandi?</button>
              </div>
              <div className="password-input">
                <input
                  id="password"
                  name="password"
                  type={showPassword ? "text" : "password"}
                  placeholder="Masukkan kata sandi"
                  autoComplete="current-password"
                  onChange={(e) => setPassword(e.target.value)}
                  required
                />
                <button
                  className="password-toggle"
                  type="button"
                  onClick={() => setShowPassword((visible) => !visible)}
                  aria-label={showPassword ? "Sembunyikan kata sandi" : "Tampilkan kata sandi"}
                >
                  {showPassword ? "Sembunyikan" : "Tampilkan"}
                </button>
              </div>

              <label className="remember-me">
                <input type="checkbox" name="remember" />
                <span>Ingat saya</span>
              </label>

              {notice && <p className="login-notice" role="status">{notice}</p>}

              <button className="login-submit" type="submit">Masuk ke akun</button>
            </form>

            <p className="login-help">
              Belum punya akun? <span>Hubungi administrator</span>
            </p>
            <p className="login-legal">© 2026 VisitFlow. Semua hak dilindungi.</p>
          </div>
        </section>
      </div>
    </main>
  );
}