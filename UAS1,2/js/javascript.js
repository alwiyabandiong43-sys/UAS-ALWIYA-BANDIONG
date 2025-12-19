/************************************************
 * 1. Array objek buku (sesuai tampilan HTML)
 ************************************************/
const katalogBuku = [
    {
        id: 1,
        judul: "Bumi Manusia",
        penulis: "Ananta Toer",
        harga: 150000,
        stok: 10
    },
    {
        id: 2,
        judul: "Laskar Pelangi",
        penulis: "Andrea Hirata",
        harga: 100000,
        stok: 8
    },
    {
        id: 3,
        judul: "Negeri 5 Menara",
        penulis: "Ahmad Fuadi",
        harga: 120000,
        stok: 5
    }
];

/************************************************
 * 2. Fungsi cari buku
 ************************************************/
function cariBuku(kataKunci) {
    const hasil = katalogBuku.filter(buku =>
        buku.judul.toLowerCase().includes(kataKunci.toLowerCase()) ||
        buku.penulis.toLowerCase().includes(kataKunci.toLowerCase())
    );

    if (hasil.length > 0) {
        console.log("Buku ditemukan:");
        hasil.forEach((buku, index) => {
            console.log(
                `${index + 1}. "${buku.judul}" oleh ${buku.penulis}, Harga: Rp ${buku.harga.toLocaleString()}, Stok: ${buku.stok}`
            );
        });
    } else {
        console.log("Buku tidak ditemukan");
    }
}

/************************************************
 * 3. Fungsi hitung total harga
 ************************************************/
function hitungTotalHarga(bukuIds) {
    let total = 0;

    bukuIds.forEach(id => {
        const buku = katalogBuku.find(b => b.id === id);
        if (buku) {
            total += buku.harga;
        }
    });

    return total;
}

/************************************************
 * 4. Fungsi update stok buku
 ************************************************/
function updateStok(idBuku, jumlah) {
    const buku = katalogBuku.find(b => b.id === idBuku);

    if (buku && buku.stok >= jumlah) {
        buku.stok -= jumlah;
        return true;
    }
    return false;
}

/************************************************
 * 5. Event listener tombol "Beli"
 ************************************************/
document.querySelectorAll(".book-card button").forEach((button, index) => {
    button.addEventListener("click", () => {
        const buku = katalogBuku[index];

        if (updateStok(buku.id, 1)) {
            alert(
                `Buku berhasil dibeli!\n\n` +
                `Judul  : ${buku.judul}\n` +
                `Penulis: ${buku.penulis}\n` +
                `Harga  : Rp ${buku.harga.toLocaleString()}\n` +
                `Sisa Stok: ${buku.stok}`
            );
        } else {
            alert("Maaf, stok buku habis!");
        }
    });
});

/************************************************
 * 6. Contoh pemanggilan fungsi (Console)
 ************************************************/
cariBuku("Java");
console.log("Total Harga: Rp", hitungTotalHarga([1, 2]));
