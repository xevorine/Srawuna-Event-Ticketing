# Rules untuk Walkthroughs
Setiap kali agent selesai mengerjakan sebuah tugas atau branch baru dan diminta/perlu untuk memperbarui dokumentasi di dalam folder `.walkthroughs/`, dokumentasi tersebut **HARUS** ditulis dengan sangat detail dan lengkap. 

Tujuannya adalah sebagai bahan belajar (*learning material*) bagi USER.
Setidaknya harus mencakup:
1. **Latar Belakang/Tujuan**: Mengapa fitur/perubahan ini dilakukan.
2. **Database & Schema**: Perubahan migrasi, penambahan field/tabel, alasan tipe data, dan database constraints.
3. **Application Layer (Model & Logic)**: Hubungan antar model, attributes casting, dan business logic.
4. **API/Routing**: Endpoint yang di-*expose*, Form Requests (Validasi spesifik), Middleware, dan Policy.
5. **Testing**: Skenario apa saja yang diuji dan mengapa skenario tersebut diuji.
6. Penjelasan singkat mengenai *kode* tertentu jika dirasa rumit atau perlu ditekankan.
7. **Daftar Perubahan File & Code Snippet**: Alih-alih membuat bab terpisah di bawah untuk perubahan file, **campurkan (embed)** penjelasan perubahan file/kode langsung ke dalam bab yang relevan (misalnya di bab Database, API & Routing, atau Frontend). Tunjukkan secara jelas cuplikan kode mana yang ditambah, diganti, atau dihilangkan (dari X menjadi Y) pada bagian tersebut agar konteksnya jelas.
