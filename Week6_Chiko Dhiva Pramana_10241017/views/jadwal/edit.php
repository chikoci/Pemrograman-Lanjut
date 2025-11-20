<div class="container">
    <h2>Edit Jadwal</h2>

    <?php 
    $jadwal = $data['jadwal']; // Data jadwal saat ini
    $nama_matakuliah = $data['nama_matakuliah']; // Nama matkul yang didapat dari controller
    ?>
    
    <?php if (isset($data['errors']['db'])): ?>
        <p class="error"><?php echo $data['errors']['db']; ?></p>
    <?php endif; ?>

    <form action="<?php echo BASE_URL_ROUTE; ?>Jadwal/update/<?php echo $jadwal['id']; ?>" method="POST">
        
        <div>
            <label>Nama Mata Kuliah:</label>
            <input type="text" name="nama_matakuliah" value="<?php echo htmlspecialchars($nama_matakuliah); ?>">
             <?php if (isset($data['errors']['nama_matakuliah'])): ?>
                <span class="error"><?php echo $data['errors']['nama_matakuliah']; ?></span>
            <?php endif; ?>
        </div>

        <div>
            <label>Dosen:</label>
            <select name="dosen_id">
                <option value="">-- Pilih Dosen --</option>
                <?php foreach ($data['dosen'] as $dosen): ?>
                    <option value="<?php echo $dosen['id']; ?>" <?php echo ($dosen['id'] == $jadwal['dosen_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dosen['nama_dosen']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
             <?php if (isset($data['errors']['dosen_id'])): ?>
                <span class="error"><?php echo $data['errors']['dosen_id']; ?></span>
            <?php endif; ?>
        </div>
        
        <div>
            <label>Hari:</label>
            <select name="hari_id">
                <option value="">-- Pilih Hari --</option>
                <?php foreach ($data['hari'] as $hari): ?>
                    <option value="<?php echo $hari['id']; ?>" <?php echo ($hari['id'] == $jadwal['hari_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($hari['nama_hari']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
             <?php if (isset($data['errors']['hari_id'])): ?>
                <span class="error"><?php echo $data['errors']['hari_id']; ?></span>
            <?php endif; ?>
        </div>
        
        <div>
            <label>Waktu:</label>
            <select name="waktu_id">
                <option value="">-- Pilih Waktu --</option>
                <?php foreach ($data['waktu'] as $waktu): ?>
                    <option value="<?php echo $waktu['id']; ?>" <?php echo ($waktu['id'] == $jadwal['waktu_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($waktu['sesi'] . ' (' . $waktu['waktu_mulai'] . ' - ' . $waktu['waktu_selesai'] . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
             <?php if (isset($data['errors']['waktu_id'])): ?>
                <span class="error"><?php echo $data['errors']['waktu_id']; ?></span>
            <?php endif; ?>
        </div>
        
        <div>
            <label>Ruang:</label>
            <select name="ruang_id">
                <option value="">-- Pilih Ruang --</option>
                <?php foreach ($data['ruang'] as $ruang): ?>
                    <option value="<?php echo $ruang['id']; ?>" <?php echo ($ruang['id'] == $jadwal['ruang_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($ruang['nama_ruang']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
             <?php if (isset($data['errors']['ruang_id'])): ?>
                <span class="error"><?php echo $data['errors']['ruang_id']; ?></span>
            <?php endif; ?>
        </div>
        
        <div>
            <label>Semester:</label>
            <input type="number" name="semester" min="1" max="8" value="<?php echo htmlspecialchars($jadwal['semester']); ?>">
             <?php if (isset($data['errors']['semester'])): ?>
                <span class="error"><?php echo $data['errors']['semester']; ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-success">Update</button>
        <a href="<?php echo BASE_URL_ROUTE; ?>Jadwal" class="btn" style="background-color: #6c757d;">Batal</a>
    </form>
</div>