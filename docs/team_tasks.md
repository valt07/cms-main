# Pembagian Tugas Tim HeadlineCore

**Total Anggota: 5 Orang**
- **Backend (BE):** 2 Orang
- **Frontend (FE):** 3 Orang

---

## 🔧 Tim Backend (Laravel API & Logic)

| Peran | Tanggung Jawab Utama | Rincian Tugas |
| :--- | :--- | :--- |
| **Backend 1**<br>*(Lead / Core System)* | **Setup, Auth, Core CRUD** | 1. **Initial Setup**: Install Laravel, Config DB, Repo setup.<br>2. **Authentication**: Setup Breeze, Modify User table (roles).<br>3. **Spatie Permissions**: Config roles (admin, editor, author).<br>4. **Article Resource**: Migration & Model & Controller (`index`, `create`, `store`).<br>5. **API/Routes**: Define `web.php` routes & Middleware groups. |
| **Backend 2**<br>*(Workflow & Support)* | **Workflow, Media, Seeding** | 1. **Editorial Logic**: Controller `EditorialController` (`approve`, `reject`).<br>2. **File Storage**: Handle image upload storage & optimized links.<br>3. **Comments DB**: Migration & Model untuk `EditorialComment`.<br>4. **Seeding**: Buat `RoleSeeder` & `ContentSeeder` (dummy articles).<br>5. **Public Controller**: Logic untuk fetch published articles. |

---

## 🎨 Tim Frontend (React & Inertia)

| Peran | Tanggung Jawab Utama | Rincian Tugas |
| :--- | :--- | :--- |
| **Frontend 1**<br>*(Public & UI Layouts)* | **Landing Page & Style System** | 1. **Design System**: Setup Tailwind theme, Fonts, Colors.<br>2. **Layouts**: Bikin `GuestLayout` & `AuthenticatedLayout` (responsive navbar).<br>3. **Homepage**: Halaman `Welcome.jsx` (Grid artikel publik).<br>4. **Article Read**: Halaman `Article/Show.jsx` (Tampilan baca detail).<br>5. **Validation UI**: Styling pesan error/validasi global. |
| **Frontend 2**<br>*(Author Experience)* | **Dashboard & Forms** | 1. **Author Dashboard**: Halaman list artikel user (`My Articles`).<br>2. **Create/Edit Form**: Form input kompleks (Title, Rich Text Editor, Checkbox Categories).<br>3. **Form Logic**: Handle state `draft` vs `submitted`.<br>4. **Image Preview**: Fitur preview gambar sebelum upload di form.<br>5. **Feedback UI**: Tampilan status label (Draft/Published/Rejected). |
| **Frontend 3**<br>*(Editorial & Admin)* | **Review System & Controls** | 1. **Editorial Dashboard**: Tabel list artikel masuk (`submitted`).<br>2. **Review Page**: Halaman split view (Konten vs Komentar/Action).<br>3. **Action Buttons**: Logika tombol Approve/Reject dengan konfirmasi.<br>4. **Comment Section**: UI untuk chat/feedback editor.<br>5. **Admin Panel**: (Opsional) Halaman manage user/category jika waktu cukup. |

---

## 🤝 Kolaborasi Kunci

1. **BE 1 & FE 2**: Memastikan data form artikel (JSON payload) sesuai dengan validasi backend.
2. **BE 2 & FE 3**: Sinkronisasi logika status (`approved`, `rejected`) agar UI update realtime/setelah refresh.
3. **FE 1 & Semua**: Memastikan komponen UI (tombol, input) konsisten di semua halaman.
