# UI-10. Perbaikan Halaman Autentikasi & Integrasi Google OAuth (ui/auth)

## 1. Meta Data Branch
| Urutan | Branch | Cakupan utama | Dependency |
|---:|---|---|---|
| UI-10 | `fix-ui/auth` | Login, Register | `ui/auth`, `feat/auth` |

## 2. Latar Belakang & Tujuan
Setelah proses migrasi (porting) dari UI Figma React ke dalam kerangka Vue 3 Inertia, terdapat beberapa elemen yang terlewat atau tertimpa saat *merge conflict*. Salah satu fitur krusial yang hilang dari antarmuka adalah tombol **Masuk dengan Google (Google OAuth)** yang sebelumnya telah diimplementasikan di *backend*.

**Tujuan Pembaruan ini:**
- **Mengembalikan Fitur Google OAuth**: Menyisipkan kembali tombol *login/register* via Google ke dalam form.
- **Konsistensi Visual**: Memastikan tampilan tombol Google selaras dengan pedoman *Design System* Figma yang baru, dengan menggunakan *border* tipis, *shadow* halus, efek *hover*, serta *divider* garis "Atau gunakan email".

---

## 3. Detail Perubahan

### [Login.vue](file:///d:/Work/Srawuna-Event-Ticketing/resources/js/Pages/Auth/Login.vue) & [Register.vue](file:///d:/Work/Srawuna-Event-Ticketing/resources/js/Pages/Auth/Register.vue)
- **Penambahan Tombol Google**: Tombol ditambahkan di atas kolom form email utama. Tombol ini di-render menggunakan tag `<a>` yang mengarah langsung ke *endpoint* `route('google.redirect')`.
- **Penyesuaian Gaya (Styling)**:
  ```vue
  <a :href="route('google.redirect')" class="flex w-full items-center justify-center gap-3 rounded-lg bg-white px-3 py-2.5 text-sm font-medium text-ink-950 border border-border shadow-sm hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-700 transition-colors">
      <svg class="h-5 w-5" ...> <!-- Logo Google --> </svg>
      Masuk dengan Google
  </a>
  ```
- **Penambahan Divider**: Menambahkan komponen garis pemisah (*divider*) horizontal bergaya modern bertuliskan "Atau gunakan email" yang memisahkan opsi OAuth dengan formulir kredensial bawaan.

Pembaruan ini memastikan fungsionalitas Google OAuth yang sudah dibuat sebelumnya dapat diakses kembali oleh pengguna dengan pengalaman antarmuka (*UI/UX*) yang kohesif.
