<div class="container">
    <h2>Recycle Bin (Data Jadwal Terhapus)</h2>
    <p>Data di bawah ini telah dihapus. Anda dapat memulihkannya atau menghapusnya secara permanen.</p>
    
    <a href="<?php echo BASE_URL_ROUTE; ?>Jadwal" class="btn">&larr; Kembali ke Daftar Jadwal</a>

    <?php 
    // Tampilkan tombol aksi massal hanya jika ada data
    if (!empty($data['deleted_jadwal'])): 
    ?>
        <form id="bulk-action-form" action="<?php echo BASE_URL_ROUTE; ?>Jadwal/deleteSelectedPermanent" method="POST" style="display:inline; margin-left: 10px;">
            <button type="submit" name="action" value="delete_selected" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus item yang dipilih secara permanen?');">
                Hapus yang Dipilih
            </button>
            
            <button type="button" class="btn btn-success" onclick="document.getElementById('restore-all-form').submit();">
                Pulihkan Semua
            </button>

            <button type="button" class="btn btn-danger" onclick="document.getElementById('delete-all-form').submit();">
                Hapus Semua Permanen
            </button>
        </form>

        <form id="restore-all-form" action="<?php echo BASE_URL_ROUTE; ?>Jadwal/restoreAll" method="POST" style="display: none;"></form>
        <form id="delete-all-form" action="<?php echo BASE_URL_ROUTE; ?>Jadwal/deleteAllPermanent" method="POST" style="display: none;">
             <input type="hidden" name="_method" value="DELETE"> </form>
    <?php endif; ?>
    
    <table style="margin-top: 20px;">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">
                    <input type="checkbox" id="select-all-checkbox">
                </th>
                <th>Mata Kuliah</th>
                <th>Dosen</th>
                <th>Semester</th>
                <th>Tanggal Dihapus</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['deleted_jadwal'])): ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Recycle bin kosong.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data['deleted_jadwal'] as $jadwal): ?>
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" name="selected_ids[]" value="<?php echo $jadwal['jadwal_id']; ?>" form="bulk-action-form" class="item-checkbox">
                        </td>
                        <td><?php echo htmlspecialchars($jadwal['nama_matakuliah'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($jadwal['nama_dosen'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($jadwal['semester']); ?></td>
                        <td><?php echo htmlspecialchars($jadwal['deleted_at']); ?></td>
                        <td>
                            <form action="<?php echo BASE_URL_ROUTE; ?>Jadwal/restore/<?php echo $jadwal['jadwal_id']; ?>" method="POST" style="display:inline;">
                                <button type="submit" class="btn btn-success">Restore</button>
                            </form>
                            
                            <form action="<?php echo BASE_URL_ROUTE; ?>Jadwal/deletePermanent/<?php echo $jadwal['jadwal_id']; ?>" method="POST" style="display:inline;">
                                <input type="hidden" name="_method" value="DELETE"> <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus item ini secara permanen?');">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Dapatkan checkbox 'Select All' dan semua checkbox item
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');

    if (selectAllCheckbox) {
        // Tambahkan event listener ke checkbox 'Select All'
        selectAllCheckbox.addEventListener('change', function() {
            // Setel status semua checkbox item agar sama dengan 'Select All'
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    }

    // Tambahkan event listener ke setiap checkbox item
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // Jika ada satu item yang tidak dicentang, batalkan centang 'Select All'
            if (!checkbox.checked) {
                selectAllCheckbox.checked = false;
            }
            
            // Jika semua item dicentang, centang 'Select All'
            let allChecked = true;
            itemCheckboxes.forEach(cb => {
                if (!cb.checked) {
                    allChecked = false;
                }
            });
            selectAllCheckbox.checked = allChecked;
        });
    });
</script>