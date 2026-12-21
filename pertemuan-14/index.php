<?php
session_start();

require_once("fungsi.php");
require_once("koneksi.php");

// Inisialisasi variabel.
$errors = [];
$statusValidasi = "";
$oldInput = [];
$dataKontak = [];
$dataEdit = null;
$pesanEdit = "";

// P6: PHP Dasar dan Pemrograman Sisi Peladen.
$nim = "2622500041";
$namaMahasiswa = "Atikah Lutfiah Ramadhani Rahman";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 4.00;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "tika213jaemin";

// Operator.
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;

$semesterValidProfil =
    $semester >= 1 && $semester <= $batasSemester;

$statusSemester = ($semesterValidProfil && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

// Percabangan.
if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI")
    ? "Sistem Informasi"
    : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;

    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;

    default:
        $fokusProgramStudi = "Belum ditentukan";
        break;
}

// P9: Larik terindeks.
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

// P11: Mengambil seluruh data kontak.
$sql = "SELECT * FROM tbl_kontak_2622500041";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Kueri SELECT gagal dijalankan: " . mysqli_error($koneksi));
}

while ($baris = mysqli_fetch_assoc($hasil)) {
    if (isset($baris["semster"])) {
        $baris["semester"] = $baris["semster"];
    }

    $dataKontak[] = $baris;
}

mysqli_free_result($hasil);

// P13: Mengambil dan memvalidasi ID melalui GET.
if (isset($_GET["id"])) {
    $idInput = is_string($_GET["id"])
        ? trim($_GET["id"])
        : "";

    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        $sqlEdit = "SELECT * FROM tbl_kontak_2622500041 WHERE id = ?";
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

            if (mysqli_stmt_execute($stmtEdit)) {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);

                if ($hasilEdit !== false) {
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);

                    if ($dataEdit === null) {
                        $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
                    } else {
                        $pesanEdit = "Data berhasil ditemukan.";

                        if (isset($dataEdit["semster"])) {
                            $dataEdit["semester"] = $dataEdit["semster"];
                        }
                    }

                    mysqli_free_result($hasilEdit);
                } else {
                    $pesanEdit = "Hasil pengambilan data gagal dibaca.";
                }
            } else {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            }

            mysqli_stmt_close($stmtEdit);
        }
    }
}

// P12/P14: Memproses formulir tambah dan edit.
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
// Pemrosesan formulir
}
    // P14: Memeriksa aksi formulir melalui POST.
    $aksiForm = is_string($_POST["aksi"] ?? null)
        ? $_POST["aksi"]
        : "";

    $idUpdate = null;

    // P14: Memastikan aksi formulir sesuai dengan operasi yang diizinkan.
    if (!in_array($aksiForm, ["tambah", "update"], true)) {
        $_SESSION["form_errors"] = [
            "Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."
        ];
        $_SESSION["blokir_form"] = true;

        header("Location: index.php#contact");
        exit;
    }

    // P14: Memvalidasi primary key sebelum proses UPDATE.
    if ($aksiForm === "update") {
        $idInput = is_string($_POST["id"] ?? null)
            ? trim($_POST["id"])
            : "";

        $idUpdate = filter_var(
            $idInput,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if ($idUpdate === false) {
            $_SESSION["form_errors"] = [
                "ID data tidak valid. Perubahan tidak dapat disimpan."
            ];
            $_SESSION["old_input"] = [];
            $_SESSION["blokir_form"] = true;

            header("Location: index.php#contact");
            exit;
        }
    }

    // Kode pengambilan dan pemrosesan data formulir dilanjutkan pada bagian F.
    // Mengambil data formulir.
    $nama = is_string($_POST["nama"] ?? null)
        ? trim($_POST["nama"])
        : "";

    $email = is_string($_POST["email"] ?? null)
        ? trim($_POST["email"])
        : "";

    $semesterForm = is_string($_POST["semester"] ?? null)
        ? trim($_POST["semester"])
        : "";

    $tanggal = is_string($_POST["tanggal"] ?? null)
        ? trim($_POST["tanggal"])
        : "";

    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
        ? trim($_POST["jenis_pesan"])
        : "";

    $prodi = is_string($_POST["prodi"] ?? null)
        ? trim($_POST["prodi"])
        : "";

    $pesan = is_string($_POST["pesan"] ?? null)
        ? trim($_POST["pesan"])
        : "";

    // Mengambil data checkbox.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];

    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (
                is_string($pilihan) &&
                in_array($pilihan, ["HTML", "CSS"], true)
            ) {
                $minatValid[] = $pilihan;
            }
        }
    }

    // Validasi nama.
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }

    // Validasi email.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Alamat email tidak valid.";
    }

    // Validasi semester.
    $semesterValid = filter_var(
        $semesterForm,
        FILTER_VALIDATE_INT
    );

    if (
        $semesterValid === false ||
        $semesterValid < 1 ||
        $semesterValid > 14
    ) {
        $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }

    // Validasi tanggal.
    $tanggalValid = false;

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $bagianTanggal = explode("-", $tanggal);

        $tanggalValid = checkdate(
            (int) $bagianTanggal[1],
            (int) $bagianTanggal[2],
            (int) $bagianTanggal[0]
        );
    }

    if (!$tanggalValid) {
        $errors[] = "Tanggal kunjungan tidak valid.";
    }

    // Validasi jenis pesan.
    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Jenis pesan tidak valid.";
    }

    // Validasi topik yang diminati.
    if (count($minatValid) === 0) {
        $errors[] = "Pilih minimal satu topik yang diminati.";
    }

    // Validasi program studi.
    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi tidak valid.";
    }

    // Validasi pesan.
    if ($pesan === "" || strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
    }
   $minatValid = array_values(array_unique($minatValid)); 
 
// Validasi sisi peladen (diperbarui di P14). 
if (strlen($nama) < 3 || strlen($nama) > 50) $errors[] = "Nama harus diisi 3 sampai 50 karakter."; 
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Alamat email tidak valid."; 
$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT); 
if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) $errors[] = "Semester harus 
berupa angka 1 sampai 14."; 
$tanggalValid = false; 
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) { 
  $bagianTanggal = explode("-", $tanggal); 
  $tanggalValid = checkdate((int) $bagianTanggal[1], (int) $bagianTanggal[2], (int) $bagianTanggal[0]); 
} 
if (!$tanggalValid) $errors[] = "Tanggal kunjungan tidak valid."; 
if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) $errors[] = "Jenis pesan tidak valid."; 
if (count($minatValid) === 0) $errors[] = "Pilih minimal satu topik yang diminati."; 
if (!in_array($prodi, ["SI", "TI"], true)) $errors[] = "Program studi tidak valid."; 
if ($pesan === "" || strlen($pesan) > 300) $errors[] = "Pesan harus diisi dan maksimal 300 karakter."; 
 
// Menyimpan input untuk ditampilkan kembali jika validasi gagal. 
$oldInput = [];  

    // Menyimpan input agar dapat ditampilkan kembali.
    $oldInput = [
        "nama" => $nama,
        "email" => $email,
        "semester" => $semesterForm,
        "tanggal" => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat" => $minatValid,
        "prodi" => $prodi,
        "pesan" => $pesan
    ];

    if (count($errors) > 0) {

        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInput;

        if ($aksiForm === "update") {
            $_SESSION["edit_id"] = $idUpdate;
        }

        unset($_SESSION["status_validasi"]);

    } else {

        $minat = implode(", ", $minatValid);

        if ($aksiForm === "tambah") {

            // P12: Menyimpan data baru (Create).
            $sqlInsert = "INSERT INTO tbl_kontak_2622500041
                (nama, email, semster, tanggal, jenis_pesan, minat, prodi, pesan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $sqlInsert);

            if ($stmt) {
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssisssss",
                    $nama,
                    $email,
                    $semesterValid,
                    $tanggal,
                    $jenisPesan,
                    $minat,
                    $prodi,
                    $pesan
                );

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION["status_validasi"] =
                        "Data berhasil disimpan ke database.";

                    unset($_SESSION["form_errors"]);
                    unset($_SESSION["old_input"]);
                } else {
                    $_SESSION["form_errors"] = [
                        "Data gagal disimpan ke database: " .
                        mysqli_stmt_error($stmt)
                    ];

                    $_SESSION["old_input"] = $oldInput;
                }

                mysqli_stmt_close($stmt);
            } else {
                $_SESSION["form_errors"] = [
                    "Kueri penyimpanan data gagal disiapkan: " .
                    mysqli_error($koneksi)
                ];

                $_SESSION["old_input"] = $oldInput;
            }

        } elseif ($aksiForm === "update") {

            // P14: Memeriksa keberadaan record.
            $sqlCek = "SELECT id FROM tbl_kontak_2622500041 WHERE id = ?";
            $stmtCek = mysqli_prepare($koneksi, $sqlCek);

            if (!$stmtCek) {
                $_SESSION["form_errors"] = [
                    "Kueri pemeriksaan data gagal disiapkan."
                ];

                $_SESSION["old_input"] = $oldInput;
                $_SESSION["edit_id"] = $idUpdate;

            } else {
                mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
                mysqli_stmt_execute($stmtCek);

                $hasilCek = mysqli_stmt_get_result($stmtCek);
                $recordAda = $hasilCek &&
                    mysqli_num_rows($hasilCek) > 0;

                if ($hasilCek) {
                    mysqli_free_result($hasilCek);
                }

                mysqli_stmt_close($stmtCek);

                if (!$recordAda) {
                    $_SESSION["form_errors"] = [
                        "Data dengan ID tersebut tidak ditemukan."
                    ];

                    $_SESSION["old_input"] = $oldInput;

                } else {

                    // P14: Memperbarui data menggunakan UPDATE.
                    $sqlUpdate = "UPDATE tbl_kontak_2622500041
                        SET nama = ?,
                            email = ?,
                            semster = ?,
                            tanggal = ?,
                            jenis_pesan = ?,
                            minat = ?,
                            prodi = ?,
                            pesan = ?
                        WHERE id = ?";

                    $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);

                    if ($stmtUpdate) {
                        mysqli_stmt_bind_param(
                            $stmtUpdate,
                            "ssisssssi",
                            $nama,
                            $email,
                            $semesterValid,
                            $tanggal,
                            $jenisPesan,
                            $minat,
                            $prodi,
                            $pesan,
                            $idUpdate
                        );

                        if (mysqli_stmt_execute($stmtUpdate)) {
                            $_SESSION["status_validasi"] =
                                "Data berhasil diperbarui.";

                            unset($_SESSION["form_errors"]);
                            unset($_SESSION["old_input"]);
                        } else {
                            $_SESSION["form_errors"] = [
                                "Data gagal diperbarui: " .
                                mysqli_stmt_error($stmtUpdate)
                            ];

                            $_SESSION["old_input"] = $oldInput;
                        }

                        mysqli_stmt_close($stmtUpdate);
                    } else {
                        $_SESSION["form_errors"] = [
                            "Kueri UPDATE gagal disiapkan: " .
                            mysqli_error($koneksi)
                        ];

                        $_SESSION["old_input"] = $oldInput;
                    }
                }
            }
        }
    }

    // PRG: Mengarahkan kembali ke halaman utama.
    header("Location: index.php#contact");
    exit;
}

// P14: Jika pengiriman UPDATE gagal, kembali ke mode edit record yang sama.
// Dilakukan SEBELUM session dihapus agar pesan kesalahan dan input lama tidak hilang.
if (isset($_SESSION["edit_id"]) && !isset($_GET["id"])) {
    $idRedirect = (int) $_SESSION["edit_id"];
    unset($_SESSION["edit_id"]);

    header("Location: index.php?id=" . $idRedirect . "#contact");
    exit;
}

// Mengambil pesan sementara dari session.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$blokirForm = $_SESSION["blokir_form"] ?? false;

unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);
unset($_SESSION["edit_id"]);
unset($_SESSION["blokir_form"]);

// P13 dan P14: Menentukan mode formulir dan status record.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// Menentukan sumber nilai awal formulir:
// 1) input lama jika pengiriman sebelumnya gagal, 2) data record pada mode edit, 3) kosong.
if (count($oldInput) > 0) {
    $nilaiForm = $oldInput;
} elseif ($recordDitemukan) {
    $nilaiForm = $dataEdit;
} else {
    $nilaiForm = [];
}

// Menentukan pilihan checkbox minat (larik).
if (count($oldInput) > 0) {
    $minatForm = $oldInput["minat"] ?? [];
} elseif ($recordDitemukan) {
    $minatForm = array_map(
        "trim",
        explode(",", (string) ($dataEdit["minat"] ?? ""))
    );
} else {
    $minatForm = [];
}

if (!is_array($minatForm)) {
    $minatForm = [];
}

?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="header-top">
        <h1>Profil Mahasiswa</h1>

        <button
            class="nav-toggle"
            id="navToggle"
            type="button"
            aria-label="Buka navigasi"
            aria-controls="navMenu"
            aria-expanded="false">
            &#9776;
        </button>
    </div>

    <nav>
        <ul id="navMenu">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#about">Tentang</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
    </nav>
</header>

<main>

    <section id="home">
        <h2>Selamat Datang</h2>

        <p>
            Halo, saya
            <strong><?= bersihkan($namaMahasiswa); ?></strong>.
            Saya sedang mempelajari mata kuliah
            <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong>
            pada tahun akademik
            <?= bersihkan($tahunAkademik); ?>.
        </p>

        <img
            src="foto-profil.jpg"
            alt="Foto profil Atikah Lutfiah Ramadhani Rahman">
    </section>

    <section id="about">
        <h2>Tentang Saya</h2>

        <article>
            <h3>Profil Singkat</h3>

            <p>Nama: <?= bersihkan($namaMahasiswa); ?></p>
            <p>NIM: <?= bersihkan($nim); ?></p>
            <p>
                Program Studi:
                <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?>
            </p>
            <p>
                Fokus program studi:
                <?= bersihkan($fokusProgramStudi); ?>
            </p>
            <p>
                Status mahasiswa:
                <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?>
            </p>
            <p>
                Semester:
                <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?>
            </p>
            <p>
                Sisa semester hingga batas:
                <?= bersihkan($sisaSemester); ?>
            </p>
            <p>
                Pemeriksaan rentang semester:
                <?= bersihkan($statusSemester); ?>
            </p>
            <p>
                IPK:
                <?= number_format($ipk, 2, ',', '.'); ?>
            </p>
            <p>
                Catatan tambahan:
                <?= $catatanTambahan === null
                    ? "Belum ada"
                    : bersihkan($catatanTambahan); ?>
            </p>

            <h3>Target Belajar (Perulangan for)</h3>

            <ol>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <li>
                        Target belajar ke-<?= $i; ?>:

                        <?php
                        switch ($i) {
                            case 1:
                                echo "Memahami sintaks dasar PHP.";
                                break;
                            case 2:
                                echo "Menggunakan variabel dan konstanta.";
                                break;
                            case 3:
                                echo "Menerapkan operator dan percabangan.";
                                break;
                            case 4:
                                echo "Menggunakan perulangan for dan while.";
                                break;
                            default:
                                echo "Belum dipetakan.";
                                break;
                        }
                        ?>
                    </li>
                <?php endfor; ?>
            </ol>

            <h3>Teknologi Web yang Dipelajari</h3>

            <p>
                Teknologi pertama yang dipelajari:
                <?= bersihkan($teknologiWeb[0]); ?>
            </p>

            <p>Daftar teknologi yang dipelajari:</p>

            <ul>
                <?php foreach ($teknologiWeb as $teknologi): ?>
                    <li><?= bersihkan($teknologi); ?></li>
                <?php endforeach; ?>
            </ul>

            <h3>Semester (Perulangan while)</h3>

            <ol>
                <?php
                $nomorSemester = 1;

                while ($nomorSemester <= 3) {
                    echo "<li>Semester " . $nomorSemester . "</li>";
                    $nomorSemester++;
                }
                ?>
            </ol>
        </article>
    </section>

    <section id="contact">
        <h2>Kontak</h2>

        <p>
            Kunjungi
            <a
                target="_blank"
                rel="noopener noreferrer"
                href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">
                profil GitHub saya
            </a>.
        </p>

        <form
            id="contactForm"
            class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
            <?= !$modeEdit ? 'data-validation="contact"' : '' ?>
            action="index.php"
            method="post"
            novalidate>

            <?php if ($modeEdit && $recordDitemukan): ?>
                <input type="hidden" name="aksi" value="update">
                <input
                    type="hidden"
                    name="id"
                    value="<?= bersihkan($dataEdit["id"]); ?>">
            <?php elseif (!$modeEdit): ?>
                <input type="hidden" name="aksi" value="tambah">
            <?php endif; ?>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label><br>

                <input
                    class="input-form"
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    minlength="3"
                    maxlength="50"
                    value="<?= bersihkan($nilaiForm["nama"] ?? ""); ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="email">Email</label><br>

                <input
                    class="input-form"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="nama@email.com"
                    value="<?= bersihkan($nilaiForm["email"] ?? ""); ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="semester">Semester</label><br>

                <input
                    class="input-form"
                    type="number"
                    id="semester"
                    name="semester"
                    min="1"
                    max="14"
                    value="<?= bersihkan($nilaiForm["semester"] ?? ""); ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label><br>

                <input
                    class="input-form"
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="<?= bersihkan($nilaiForm["tanggal"] ?? ""); ?>"
                    required>
            </div>

            <div class="form-group">
                <p>Jenis Pesan</p>

                <input
                    type="radio"
                    id="pertanyaan"
                    name="jenis_pesan"
                    value="pertanyaan"
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?>
                    required>

                <label for="pertanyaan">Pertanyaan</label>

                <input
                    type="radio"
                    id="saran"
                    name="jenis_pesan"
                    value="saran"
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?>>

                <label for="saran">Saran</label>
            </div>

            <div class="form-group">
                <p>Topik yang Diminati</p>

                <input
                    type="checkbox"
                    id="minat-html"
                    name="minat[]"
                    value="HTML"
                    <?= in_array("HTML", $minatForm, true) ? "checked" : ""; ?>>

                <label for="minat-html">HTML</label>

                <input
                    type="checkbox"
                    id="minat-css"
                    name="minat[]"
                    value="CSS"
                    <?= in_array("CSS", $minatForm, true) ? "checked" : ""; ?>>

                <label for="minat-css">CSS</label>
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi</label><br>

                <select
                    class="input-form"
                    id="prodi"
                    name="prodi"
                    required>

                    <option value="">-- Pilih Program Studi --</option>

                    <option
                        value="SI"
                        <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>
                        Sistem Informasi
                    </option>

                    <option
                        value="TI"
                        <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>
                        Teknik Informatika
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan</label><br>

                <textarea
                    class="input-form"
                    id="pesan"
                    name="pesan"
                    maxlength="300"
                    placeholder="Tulis pesan Anda"
                    required><?= bersihkan($nilaiForm["pesan"] ?? ""); ?></textarea>
            </div>

            <?php if ($blokirForm): ?>

                <p>
                    Formulir dinonaktifkan sementara karena ID tidak valid.
                    Muat ulang halaman untuk mengisi kembali.
                </p>

            <?php elseif ($modeEdit && $recordDitemukan): ?>

                <button type="submit">Simpan Perubahan</button>

                <a href="index.php#contact">Batal</a>

            <?php elseif (!$modeEdit): ?>

                <button type="submit">Kirim</button>

                <button type="reset">Batal</button>

            <?php endif; ?>

            <p
                class="form-feedback"
                data-form-feedback
                aria-live="polite">
            </p>

        </form>

        <?php if (isset($_GET["id"])): ?>
            <p><?= bersihkan($pesanEdit); ?></p>
        <?php endif; ?>

        <?php if (!empty($statusValidasi)): ?>
            <p class="form-feedback-success">
                <?= bersihkan($statusValidasi); ?>
            </p>
        <?php endif; ?>

        <?php if (count($errors) > 0): ?>
            <ul class="form-feedback-error">
                <?php foreach ($errors as $error): ?>
                    <li><?= bersihkan($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <article id="hasilKontak" class="submission-result">
            <h3>Data Kontak dari Basis Data</h3>

            <?php if (count($dataKontak) > 0): ?>

                <div class="kontak-grid">

                    <?php foreach ($dataKontak as $data): ?>

                        <section class="kontak-card">

                            <p>
                                <strong>ID:</strong>
                                <?= bersihkan($data["id"]); ?>
                            </p>

                            <p>
                                <a href="index.php?id=<?= (int) $data["id"]; ?>#contact">
                                    Edit
                                </a>
                            </p>

                            <p>
                                <strong>Nama:</strong>
                                <?= bersihkan($data["nama"]); ?>
                            </p>

                            <p>
                                <strong>Email:</strong>
                                <?= bersihkan($data["email"]); ?>
                            </p>

                            <p>
                                <strong>Semester:</strong>
                                <?= bersihkan($data["semester"] ?? $data["semster"] ?? ""); ?>
                            </p>

                            <p>
                                <strong>Tanggal Kunjungan:</strong>
                                <?= bersihkan($data["tanggal"]); ?>
                            </p>

                            <p>
                                <strong>Jenis Pesan:</strong>
                                <?= bersihkan($data["jenis_pesan"]); ?>
                            </p>

                            <p>
                                <strong>Topik yang Diminati:</strong>
                                <?= bersihkan($data["minat"]); ?>
                            </p>

                            <p>
                                <strong>Program Studi:</strong>
                                <?= bersihkan($data["prodi"]); ?>
                            </p>

                            <p>
                                <strong>Pesan:</strong>
                                <?= nl2br(bersihkan($data["pesan"])); ?>
                            </p>

                        </section>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p>Belum ada data kontak yang tersimpan.</p>

            <?php endif; ?>
        </article>

    </section>

</main>

<footer>
    <p>
        &copy; <?= date("Y"); ?>
        <?= bersihkan($namaMahasiswa); ?>
        [<?= bersihkan($nim); ?>]
    </p>
</footer>

<script src="script.js"></script>

</body>
</html>