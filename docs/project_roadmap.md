# Roadmap Proyek HeadlineCore

**Estimasi Waktu: 4 Sprint (Misal: 4 Minggu)**

## 🏁 Phase 1: Foundation & Setup (Minggu 1)
**Fokus**: Infrastruktur dasar dan User Management.

- **Backend**:
  - [x] Install Laravel + Breeze.
  - [x] Setup Database (MySQL).
  - [x] Setup Spatie Permissions (Roles).
  - [x] Auth Routes (Login/Register/Logout).
- **Frontend**:
  - [x] Setup Tailwind CSS & Design Tokens.
  - [x] Buat Layout Dasar (`AuthenticatedLayout`, `GuestLayout`).
  - [x] Halaman Login & Register (Styling custom).

**Goal Akhir Phase 1**: User bisa register, login, dan punya role (Author/Editor).

---

## 🚀 Phase 2: Core Features - Authoring (Minggu 2)
**Fokus**: Penulis bisa membuat dan mengelola konten.

- **Backend**:
  - [x] Migration `articles`, `categories`, `tags`.
  - [x] `ArticleController` (Store, Update, Delete).
  - [x] Image Upload Handling.
- **Frontend**:
  - [x] Dashboard Penulis (`My Articles`).
  - [x] Form Write Article (Basic Inputs + File Upload).
  - [x] Integrasi API Create Article.

**Goal Akhir Phase 2**: Penulis bisa upload artikel (status: draft/submitted).

---

## 🛡️ Phase 3: Editorial Workflow (Minggu 3)
**Fokus**: Editor melakukan review dan kurasi konten.

- **Backend**:
  - [x] `EditorialController` (Index 'submitted', Update Status).
  - [x] Table `editorial_comments`.
  - [x] Middleware protection (`role:editor`).
- **Frontend**:
  - [x] Dashboard Editor (Daftar antrian review).
  - [x] Halaman Review Detail.
  - [x] Fitur Komentar & Tombol Approve/Reject.

**Goal Akhir Phase 3**: Artikel bisa diproses dari Submitted -> Published/Rejected.

---

## 🌐 Phase 4: Public View & Polish (Minggu 4)
**Fokus**: Halaman publik dan penyempurnaan UX.

- **Backend**:
  - [x] `PublicController` (Fetch published only).
  - [x] Optimization (Eager Loading, Indexing).
  - [x] Seeding Data final.
- **Frontend**:
  - [x] Homepage Landing (`Welcome.jsx`).
  - [x] Article Detail View (`Show.jsx`).
  - [x] Responsive Check (Mobile View).
  - [x] Bug Fixing & UI Polish.

**Goal Akhir Phase 4**: Aplikasi siap rilis (Deploy).
