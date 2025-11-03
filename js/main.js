    let dataAlat = [];
    let editMode = false;

    document.addEventListener("DOMContentLoaded", () => {
        muatData();
        document.getElementById("btnTambah").onclick = () => bukaModal();
        document.getElementById("alatForm").onsubmit = simpanData;
        document.getElementById("search").onkeyup = cariData;

        
    });

    async function muatData() {
        const res = await fetch("php/get_items.php");
        dataAlat = await res.json();
        tampilkanData(dataAlat);
    }

    

    function bukaModal(item = null) {
        document.getElementById("modal").classList.remove("hidden");
        if (item) {
            editMode = true;
            document.getElementById("modalTitle").innerText = "Edit Alat";
            for (const key in item) {
                if (document.getElementById(key)) document.getElementById(key).value = item[key];
            }
        } else {
            editMode = false;
            document.getElementById("modalTitle").innerText = "Tambah Alat";
            document.getElementById("alatForm").reset();
            document.getElementById("id").value = "";
        }
    }

    function tutupModal() {
        document.getElementById("modal").classList.add("hidden");
    }

    async function simpanData(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const url = editMode ? "php/update_item.php" : "php/add_item.php";
        const res = await fetch(url, { method: "POST", body: formData });
        const hasil = await res.json();
        if (hasil.status === "success") {
            tutupModal();
            muatData();
        } else {
            alert("Gagal menyimpan: " + hasil.message);
        }
    }

    function editData(id) {
        const item = dataAlat.find(a => a.id == id);
        bukaModal(item);
    }

    async function hapusData(id) {
        if (!confirm("Yakin ingin menghapus alat ini?")) return;
        const formData = new FormData();
        formData.append("id", id);
        const res = await fetch("php/delete_item.php", { method: "POST", body: formData });
        const hasil = await res.json();
        if (hasil.status === "success") muatData();
        else alert("Gagal menghapus: " + hasil.message);
    }

    function cariData(e) {
        const term = e.target.value.toLowerCase();
        const hasil = dataAlat.filter(i =>
            i.nama.toLowerCase().includes(term) ||
            i.kode.toLowerCase().includes(term) ||
            i.kategori.toLowerCase().includes(term)
        );
        tampilkanData(hasil);
    }


    async function loadPeminjaman() {
    const res = await fetch('php/get_peminjaman.php');
    const data = await res.json();

    const tbody = document.getElementById('peminjamanBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    data.forEach(p => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
        <td class="p-3">${p.nama_siswa}</td>
        <td class="p-3">${p.kelas}</td>
        <td class="p-3">${p.nama_alat}</td>
        <td class="p-3">${p.tanggal_pinjam}</td>
        <td class="p-3">${p.status}</td>
        `;
        tbody.appendChild(tr);
    });
    }

    loadPeminjaman();
