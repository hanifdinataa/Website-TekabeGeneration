<?php
// mahasiswa.php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

$angkatan = isset($_GET['angkatan']) ? (int)$_GET['angkatan'] : null;
?>

<style>
/* ========== SEARCH & TABLE STYLING ========== */
#searchInput {
    width: 100%;
    padding: 14px 20px;
    border-radius: 12px;
    border: 2px solid var(--border, #E8DED2);
    margin-bottom: 20px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 2px 8px rgba(139, 26, 26, 0.08);
}

#searchInput:focus {
    outline: none;
    border-color: var(--primary, #8B1A1A);
    box-shadow: 0 0 0 4px rgba(139, 26, 26, 0.1);
}

#searchInput::placeholder {
    color: var(--text-light, #9B8B7E);
}

.table-wrap {
    overflow-x: auto;
    margin-top: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(139, 26, 26, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
}

table thead {
    background: linear-gradient(135deg, var(--primary, #8B1A1A) 0%, var(--primary-light, #A52A2A) 100%);
    color: white;
}

table th {
    padding: 16px 14px;
    text-align: left;
    font-weight: 700;
    font-size: 0.95rem;
    letter-spacing: 0.3px;
    text-transform: uppercase;
    border: none;
}

table td {
    padding: 14px;
    border-bottom: 1px solid var(--border, #E8DED2);
    text-align: left;
    color: var(--text-secondary, #6B5D54);
    transition: all 0.2s ease;
}

table tbody tr {
    transition: all 0.3s ease;
    animation: fadeInRow 0.5s ease-out;
}

@keyframes fadeInRow {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

table tbody tr:hover {
    background: linear-gradient(90deg, rgba(139, 26, 26, 0.04) 0%, rgba(139, 26, 26, 0.02) 100%);
    transform: scale(1.01);
    box-shadow: 0 2px 8px rgba(139, 26, 26, 0.08);
}

table tbody tr:last-child td {
    border-bottom: none;
}

th.sortable {
    cursor: pointer;
    user-select: none;
    position: relative;
    transition: all 0.2s ease;
}

th.sortable:hover {
    background: rgba(255, 255, 255, 0.1);
}

th.sortable:after {
    content: " ⇅";
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.7);
    margin-left: 6px;
}

/* Foto styling */
table td img {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(139, 26, 26, 0.15);
    transition: all 0.3s ease;
    border: 2px solid var(--border, #E8DED2);
}

table td img:hover {
    transform: scale(1.15);
    box-shadow: 0 4px 16px rgba(139, 26, 26, 0.25);
    border-color: var(--primary, #8B1A1A);
}

/* Link styling */
table td a {
    color: var(--primary, #8B1A1A);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s ease;
    position: relative;
}

table td a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary, #8B1A1A);
    transition: width 0.3s ease;
}

table td a:hover {
    color: var(--primary-dark, #6B0F0F);
}

table td a:hover::after {
    width: 100%;
}

/* Angkatan List Styling */
.angkatan-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
    margin-top: 20px;
}

.angkatan-card {
    background: linear-gradient(135deg, var(--primary, #8B1A1A) 0%, var(--primary-light, #A52A2A) 100%);
    padding: 24px;
    border-radius: 14px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(139, 26, 26, 0.2);
    border: 2px solid transparent;
    animation: fadeIn 0.5s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.angkatan-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 24px rgba(139, 26, 26, 0.3);
    border-color: var(--accent, #D4AF37);
}

.angkatan-card a {
    color: white;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.3rem;
    display: block;
    letter-spacing: 0.5px;
}

/* Responsive */
@media (max-width: 768px) {
    .table-wrap {
        border-radius: 8px;
    }
    
    table th, table td {
        padding: 10px 8px;
        font-size: 0.9rem;
    }
    
    table td img {
        width: 40px;
        height: 40px;
    }
    
    .angkatan-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 12px;
    }
    
    .angkatan-card {
        padding: 20px;
    }
    
    .angkatan-card a {
        font-size: 1.1rem;
    }
}

@media (max-width: 480px) {
    table th:first-child,
    table td:first-child {
        display: none;
    }
    
    .angkatan-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<?php

if($angkatan){
    $stmt = $pdo->prepare("SELECT * FROM students WHERE angkatan = :angkatan ORDER BY nama");
    $stmt->execute(['angkatan' => $angkatan]);
    $students = $stmt->fetchAll();
    ?>

    <div class="card">
        <h2>Mahasiswa TEKABE'<?= substr($angkatan, 2) ?></h2>

        <?php if(!$students): ?>
            <p>Tidak ada data untuk angkatan ini.</p>

        <?php else: ?>

            <!-- Search bar -->
            <input type="text" id="searchInput" placeholder="🔍 Cari nama / NIM / jurusan ...">

            <div class="table-wrap">
                <table id="tableData">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th class="sortable">Nama</th>
                            <th class="sortable">NIM</th>
                            <th class="sortable">Jurusan</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $i => $s): 
                            $foto = $s['foto'] ? 'assets/uploads/' . htmlspecialchars($s['foto']) : 'assets/uploads/default.png';
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><img src="<?= $foto ?>" alt="Foto"></td>
                            <td><a href="mahasiswa_view.php?id=<?= $s['id'] ?>"><?= htmlspecialchars($s['nama']) ?></a></td>
                            <td><?= htmlspecialchars($s['nim']) ?></td>
                            <td><?= htmlspecialchars($s['jurusan']) ?></td>
                            <td><?= htmlspecialchars($s['email']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </div>

<?php
} else { ?>

    <div class="card">
      <h2>Daftar Angkatan</h2>
      <p>Pilih angkatan untuk melihat daftar mahasiswa.</p>
      
      <div class="angkatan-grid">
        <?php for($y=2017;$y<=2025;$y++): ?>
          <div class="angkatan-card">
            <a href="mahasiswa.php?angkatan=<?= $y ?>">TEKABE'<?= substr($y,2) ?></a>
          </div>
        <?php endfor; ?>
      </div>
    </div>

<?php
}

require_once __DIR__ . '/includes/footer.php';
?>

<!-- SEARCH + SORT SCRIPT -->
<script>
const searchInput = document.getElementById("searchInput");
const table = document.getElementById("tableData");
if(table) {
    const rows = table.getElementsByTagName("tr");

    // Live search filter
    searchInput.addEventListener("keyup", function() {
        const searchValue = this.value.toLowerCase();
        for (let i = 1; i < rows.length; i++) {
            const rowText = rows[i].textContent.toLowerCase();
            rows[i].style.display = rowText.includes(searchValue) ? "" : "none";
        }
    });

    // Sorting function
    document.querySelectorAll("th.sortable").forEach((header, index) => {
        header.addEventListener("click", () => {
            sortTable(index + 1);
        });
    });

    function sortTable(colIndex) {
        let switching = true;
        let direction = "asc";
        let shouldSwitch;
        while (switching) {
            switching = false;
            let rows = table.rows;
            for (let i = 1; i < rows.length - 1; i++) {
                shouldSwitch = false;
                let x = rows[i].getElementsByTagName("td")[colIndex].innerText.toLowerCase();
                let y = rows[i + 1].getElementsByTagName("td")[colIndex].innerText.toLowerCase();

                if ((direction === "asc" && x > y) || (direction === "desc" && x < y)) {
                    shouldSwitch = true;
                    break;
                }
            }
            if (shouldSwitch) {
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                switching = true;
            } else {
                if (direction === "asc") {
                    direction = "desc";
                    switching = true;
                }
            }
        }
    }
}
</script>