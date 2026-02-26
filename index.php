<?php

require_once "koneksi/koneksi.php";

$res_total = mysqli_query($conn, "SELECT SUM(jumlah_murid) as total FROM kelas");
$total_porsi = mysqli_fetch_assoc($res_total)['total'] ?? 0;

$res_sudah = mysqli_query ($conn,"SELECT SUM(jumlah_murid) as total FROM kelas");
$sudah_porsi = mysqli_fetch_assoc($res_sudah)['total'] ?? 0;

$sisa_porsi = $total_porsi - $sudah_porsi;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Monitoring MBG - Wood Edition</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>🍴 Monitoring Porsi MBG</h2>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Total Target Porsi</h4>
            <p><?php echo $total_porsi; ?></p>
        </div>
        <div class="stat-card" style="border-left-color: var(--accent-orange);">
            <h4>Porsi Belum Terkirim</h4>
            <p><?php echo $sisa_porsi; ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kelas</th>
                <th>Murid</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
            while($row = mysqli_fetch_assoc($query)):
                $is_done = ($row['status_mbg'] == 'Sudah');
            ?>
            <tr>
                <td><strong><?php echo $row['nama_kelas']; ?></strong></td>
                <td><?php echo $row['jumlah_murid']; ?> Siswa</td>
                <td>
                    <span class="status-badge <?php echo $is_done ? 'status-sudah' : 'status-belum'; ?>">
                        <?php echo $row['status_mbg']; ?>
                    </span>
                </td>
                <td>
                    <?php if(!$is_done): ?>
                        <a href="update_status.php?id=<?php echo $row['id']; ?>" class="btn-action">Terima Makanan</a>
                    <?php else: ?>
                        <small style="color: #bbb;">Selesai: <?php echo date('H:i', strtotime($row['waktu_terima'])); ?></small>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div style="text-align: center; margin-top: 30px;">
        <a href="reset.php" onclick="return confirm('Reset status semua kelas untuk hari baru?')" style="color: #bbb; text-decoration: none; font-size: 12px;">Reset Data Harian</a>
    </div>
</div>

</body>
</html>