# Repository Instructions

## Source of Truth

Sebelum mengubah kode, baca dokumen yang relevan:

- `Prd.md` untuk scope dan acceptance criteria.
- `Architecture.md` untuk boundary dan application action.
- `Rules.md` untuk state transition dan permission.
- `Schema.md` untuk tabel, constraint, dan invariant.
- `Design.md` untuk flow serta perilaku UI.
- `Branching.md` untuk pemilihan branch dan urutan dependency.

Jika dokumen berbeda, jangan menebak. Selaraskan kontraknya sebelum implementasi.

## Git Workflow

- Jangan mengembangkan fitur langsung pada `main`.
- Buat branch berumur pendek dari `main` terbaru.
- Pilih prefix `feat/`, `fix/`, `chore/`, `refactor/`, `docs/`, atau `test/`.
- Gunakan branch pada peta implementasi `Branching.md` bila scope-nya cocok.
- Satu branch dan pull request hanya memuat satu perubahan yang koheren.
- Jangan membuat semua branch roadmap sekaligus.
- Jangan mencampur perubahan tidak terkait atau membatalkan perubahan pengguna.

Migration, implementasi, policy, UI, dan test yang membentuk satu use case harus
masuk ke branch yang sama. Dependency harus di-merge lebih dahulu kecuali pekerjaan
memang memakai stacked pull request.

## Delivery

- Ikuti pola dan tooling Laravel yang sudah ada di repository.
- Jalankan formatter, static analysis, dan test yang relevan sebelum commit.
- Gunakan Conventional Commits.
- Perbarui blueprint bila implementasi mengubah kontrak produk atau data.
- Jangan commit `.env`, credential, token, private key, log sensitif, `vendor`, atau
  `node_modules`.
