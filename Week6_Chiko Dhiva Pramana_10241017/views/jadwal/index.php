<?php
// data dikirim dari controller
$jadwal_list = $data['jadwal'];
$current_semester = $data['semester'];
$current_search = $data['search'];
$sort = $data['sort'];
$page = $data['page'];
$total_pages = $data['total_pages'];

// URL dasar untuk link di halaman ini
$base_link_url = BASE_URL_ROUTE . "Jadwal";
?>

<div class="container">
    <h2>Jadwal Mata Kuliah - Semester <?php echo $current_semester; ?></h2>
    
    <form action="<?php echo BASE_URL_ASSET; ?>/index.php" method="GET" class="filter-form">
        <input type="hidden" name="url" value="Jadwal">
        <input type="text" name="q" placeholder="Cari Matkul, Dosen, Ruang..." value="<?php echo htmlspecialchars($current_search); ?>">
        <label>Semester:</label>
        <select name="semester">
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="<?php echo $i; ?>" <?php if($current_semester == $i) echo 'selected'; ?>><?php echo $i; ?></option>
            <?php endfor; ?>
        </select>
        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
        <button type="submit">Filter</button>
    </form>
    
    <a href="<?php echo BASE_URL_ROUTE; ?>Jadwal/create" class="btn btn-success">Tambah Jadwal Baru</a>
    <a href="<?php echo BASE_URL_ROUTE; ?>Jadwal/recycleBin" class="btn" style="background-color: #ffc107; color: black;">Recycle Bin</a>

    <?php if (!empty($jadwal_list)): // Tampilkan hanya jika ada data ?>
        <form id="bulk-action-form" action="<?php echo BASE_URL_ROUTE; ?>Jadwal/softDeleteSelected" method="POST" style="display:inline;">
            <button type="submit" name="action" value="delete_selected" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus item yang dipilih? (Akan masuk ke Recycle Bin)');">
                Hapus yang Dipilih
            </button>
        </form>
    <?php endif; ?>

    <hr>
    
    <table class="jadwal-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">
                    <input type="checkbox" id="select-all-checkbox">
                </th>
                <th><a href="<?php echo $base_link_url; ?>&semester=<?php echo $current_semester; ?>&q=<?php echo $current_search; ?>&sort=hari_id">Hari</a></th>
                <th>Waktu (Sesi)</th>
                <th><a href="<?php echo $base_link_url; ?>&semester=<?php echo $current_semester; ?>&q=<?php echo $current_search; ?>&sort=nama_matakuliah">Mata Kuliah</a></th>
                <th><a href="<?php echo $base_link_url; ?>&semester=<?php echo $current_semester; ?>&q=<?php echo $current_search; ?>&sort=nama_dosen">Dosen</a></th>
                <th><a href="<?php echo $base_link_url; ?>&semester=<?php echo $current_semester; ?>&q=<?php echo $current_search; ?>&sort=nama_ruang">Ruang</a></th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($jadwal_list)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada jadwal untuk semester ini atau data tidak ditemukan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($jadwal_list as $jadwal): ?>
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" name="selected_ids[]" value="<?php echo $jadwal['jadwal_id']; ?>" form="bulk-action-form" class="item-checkbox">
                        </td>
                        <td><?php echo htmlspecialchars($jadwal['nama_hari']); ?></td>
                        <td><?php echo htmlspecialchars($jadwal['waktu_mulai'] . ' - ' . $jadwal['waktu_selesai'] . ' (' . $jadwal['sesi'] . ')'); ?></td>
                        <td><?php echo htmlspecialchars($jadwal['nama_matakuliah']); ?></td>
                        <td><?php echo htmlspecialchars($jadwal['nama_dosen']); ?></td>
                        <td><?php echo htmlspecialchars($jadwal['nama_ruang']); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL_ROUTE; ?>Jadwal/edit/<?php echo $jadwal['jadwal_id']; ?>" class="btn" style="background-color: #17a2b8;">Edit</a>
                            <form action="<?php echo BASE_URL_ROUTE; ?>Jadwal/softDelete/<?php echo $jadwal['jadwal_id']; ?>" method="POST" style="display:inline;">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?');">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="pagination">
        <?php
        $base_pagination_url = $base_link_url . "&semester=$current_semester&q=$current_search&sort=$sort";
        if ($page > 1) {
            echo "<a href='{$base_pagination_url}&page=".($page-1)."'>&laquo; Previous</a>";
        }
        for ($i = 1; $i <= $total_pages; $i++) {
            $activeClass = ($i == $page) ? 'active' : '';
            echo "<a class='$activeClass' href='{$base_pagination_url}&page=$i'>$i</a>";
        }
        if ($page < $total_pages) {
            echo "<a href='{$base_pagination_url}&page=".($page+1)."'>Next &raquo;</a>";
        }
        ?>
    </div>

</div>

<script>
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    }

    if (itemCheckboxes.length > 0) { // Pastikan ada checkbox item
        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (!checkbox.checked) {
                    selectAllCheckbox.checked = false;
                }
                
                let allChecked = true;
                itemCheckboxes.forEach(cb => {
                    if (!cb.checked) {
                        allChecked = false;
                    }
                });
                // Hanya centang 'Select All' jika semua item dicentang
                selectAllCheckbox.checked = allChecked; 
            });
        });
        // Inisialisasi status 'Select All' saat halaman dimuat
        let allCheckedOnInit = true;
        itemCheckboxes.forEach(cb => {
            if (!cb.checked) {
                allCheckedOnInit = false;
            }
        });
        if(itemCheckboxes.length > 0) { // Hanya jika ada item
           selectAllCheckbox.checked = allCheckedOnInit;
        } else {
           selectAllCheckbox.checked = false; // Kosongkan jika tidak ada item
        }

    } else if (selectAllCheckbox) {
        // Jika tidak ada item sama sekali, nonaktifkan dan kosongkan 'Select All'
        selectAllCheckbox.disabled = true;
        selectAllCheckbox.checked = false;
    }
</script>