const alatGrid = document.getElementById("alatGrid");
const modalPinjam = document.getElementById("modalPinjam");
const alatDipinjam = document.getElementById("alatDipinjam");
const btnKonfirmasi = document.getElementById("btnKonfirmasi");

let alatTerpilih = null;

// 🔹 Ambil data alat dari database
async function loadAlat() {
  try {
    const res = await fetch("php/get_items.php");
    const data = await res.json();

    alatGrid.innerHTML = data.map(alat => `
      <div class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition relative">
        <div class="text-4xl mb-3">${alat.icon || "🔧"}</div>
        <h3 class="font-semibold text-lg">${alat.nama}</h3>
        <p class="text-sm text-gray-500">${alat.kategori}</p>
        <p class="mt-2 text-sm">Stok: <b>${alat.jumlah}</b></p>
        <p class="text-sm">Kondisi: <b>${alat.kondisi}</b></p>
        <button onclick="pinjamAlat(${alat.id}, '${alat.nama}')" 
          class="mt-4 w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
          Pinjam
        </button>
      </div>
    `).join("");

  } catch (error) {
    console.error("Gagal memuat data alat:", error);
    alatGrid.innerHTML = `<p class="text-red-500">Gagal memuat daftar alat.</p>`;
  }
}

// 🔹 Buka modal pinjam
function pinjamAlat(id, nama) {
  alatTerpilih = id;
  alatDipinjam.textContent = `Apakah kamu ingin meminjam alat "${nama}" ini?`;
  modalPinjam.classList.remove("hidden");
}

// 🔹 Tutup modal
function tutupModal() {
  modalPinjam.classList.add("hidden");
  alatTerpilih = null;
}

// 🔹 Konfirmasi peminjaman
btnKonfirmasi.addEventListener("click", async () => {
  const namaSiswa = document.getElementById("namaSiswa").value.trim();
  const kelas = document.getElementById("kelas").value.trim();

  if (!namaSiswa || !kelas) {
    alert("Isi data siswa terlebih dahulu!");
    return;
  }

  try {
    const formData = new FormData();
    formData.append('nama_siswa', namaSiswa);
    formData.append('kelas', kelas);
    formData.append('alat_id', alatTerpilih);

    const res = await fetch('php/pinjam_alat.php', { method: 'POST', body: formData });
    const result = await res.text();

    alert(result);
    tutupModal();
    loadAlat();
    loadPeminjaman();

  } catch (err) {
    console.error(err);
    alert("Terjadi kesalahan saat meminjam alat.");
  }
});

// 🔹 Tampilkan daftar peminjaman siswa
async function loadPeminjaman() {
  try {
    const res = await fetch("php/get_peminjaman.php");
    const data = await res.json();

    const listContainer = document.createElement("div");
    listContainer.className = "mt-10 bg-white shadow-md rounded-xl p-6";

    listContainer.innerHTML = `
      <h3 class="text-xl font-semibold mb-4 text-green-700">Daftar Peminjaman Kamu</h3>
      ${
        data.length === 0 
        ? "<p class='text-gray-500'>Belum ada alat yang dipinjam.</p>"
        : data.map(p => `
            <div class="flex justify-between items-center border-b py-2">
              <div>
                <p class="font-medium">${p.nama_alat || "Tidak diketahui"}</p>
                <p class="text-sm text-gray-500">${p.kelas} • ${new Date(p.tanggal_pinjam).toLocaleString('id-ID')}</p>
              </div>
              <button onclick="kembalikan(${p.id})" 
                class="bg-red-500 text-white px-4 py-1 rounded-lg hover:bg-red-600">Kembalikan</button>
            </div>
          `).join("")
      }
    `;

    const oldList = document.querySelector("#listPeminjaman");
    if (oldList) oldList.remove();

    listContainer.id = "listPeminjaman";
    document.querySelector("main").appendChild(listContainer);

  } catch (err) {
    console.error("Gagal memuat data peminjaman:", err);
  }
}

// 🔹 Kembalikan alat
async function kembalikan(id) {
  if (!confirm("Yakin ingin mengembalikan alat ini?")) return;

  const res = await fetch("php/kembalikan.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({ id })
  });

  const result = await res.text();
  alert(result);
  loadAlat();
  loadPeminjaman();
}

// Jalankan saat halaman dimuat
loadAlat();
loadPeminjaman();
