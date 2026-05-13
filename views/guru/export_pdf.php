<?php
require '../../vendor/autoload.php';
include '../../app/config/koneksi.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$kelas_id   = isset($_REQUEST['kelas_id']) ? $_REQUEST['kelas_id'] : '';
$kelas_nama = isset($_REQUEST['kelas_nama']) ? $_REQUEST['kelas_nama'] : '';
$tgl_awal   = isset($_REQUEST['tgl_awal']) ? $_REQUEST['tgl_awal'] : '';
$tgl_akhir  = isset($_REQUEST['tgl_akhir']) ? $_REQUEST['tgl_akhir'] : '';

if (empty($kelas_id) || empty($tgl_awal) || empty($tgl_akhir)) {
    die("Data tidak lengkap.");
}

$periode = new DatePeriod(
    new DateTime($tgl_awal),
    new DateInterval('P1D'),
    (new DateTime($tgl_akhir))->modify('+1 day')
);

$tanggal_list = [];
foreach ($periode as $tgl) {
    $tanggal_list[] = $tgl->format("Y-m-d");
}

ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 10px; }
        body { font-family: Arial, sans-serif; font-size: 9px; color: #333; }
        
        /* KUNCI UTAMA: table-layout fixed */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            table-layout: fixed; 
            word-wrap: break-word;
        }
        
        th, td { 
            border: 1px solid #ccc; 
            padding: 2px 0px; 
            text-align: center; 
            font-size: 8px; 
        }

        /* Atur Lebar Nama di sini */
        .nama { 
            text-align: left; 
            padding-left: 5px;
            width: 250px; /* Ganti angka ini untuk memperlebar/memperkecil kolom nama */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Kolom Tanggal & Rekap dibikin sangat tipis */
        .col-tgl { width: 22px; }
        .col-rekap { width: 25px; background: #f0f0f0; font-weight: bold; }

        th { background: #08246a; color: white; text-transform: uppercase; font-size: 8px; }
        
        .h { color: green; }
        .t { color: orange; }
        .a { color: red; }
        .i { color: blue; }
        .s { color: purple; }

        .title { text-align: center; margin-bottom: 2px; font-size: 14px; }
        .periode-text { text-align: center; margin-bottom: 10px; color: #666; font-size: 10px; }
    </style>
</head>
<body>

    <div class="title">LAPORAN PRESENSI <?= htmlspecialchars($kelas_nama) ?></div>
    <div class="periode-text">
        Periode: <?= date("d M Y", strtotime($tgl_awal)) ?> - <?= date("d M Y", strtotime($tgl_akhir)) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" class="nama">Nama Siswa</th>
                <th colspan="<?= count($tanggal_list) ?>">Tanggal</th>
                <th colspan="5">Total</th>
            </tr>
            <tr>
                <?php foreach($tanggal_list as $tgl): ?>
                    <th class="col-tgl"><?= date("d", strtotime($tgl)) ?></th>
                <?php endforeach; ?>
                <th class="col-rekap">H</th>
                <th class="col-rekap">T</th>
                <th class="col-rekap">A</th>
                <th class="col-rekap">I</th>
                <th class="col-rekap">S</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $siswa = $conn->query("SELECT * FROM siswa WHERE id_kelas='$kelas_id' ORDER BY nama_siswa ASC");
            while($s = $siswa->fetch_assoc()):
                $hadir = 0; $telat = 0; $alpha = 0; $izin = 0; $sakit = 0;
            ?>
            <tr>
                <td class="nama"><?= htmlspecialchars($s['nama_siswa']) ?></td>
                <?php foreach($tanggal_list as $tgl):
                    $q = $conn->query("SELECT status, waktu_absen FROM presensi WHERE nis_siswa='{$s['nis']}' AND DATE(waktu_absen)='$tgl'");
                    $status_badge = "A";
                    $class = "a";

                    if($q && $q->num_rows > 0){
                        $p = $q->fetch_assoc();
                        $status = $p['status'];
                        if($status == "Hadir"){
                            if(date('H:i:s', strtotime($p['waktu_absen'])) <= "06:45:00"){
                                $status_badge = "H"; $class = "h"; $hadir++;
                            } else {
                                $status_badge = "T"; $class = "t"; $telat++;
                            }
                        } elseif($status == "Izin"){
                            $status_badge = "I"; $class = "i"; $izin++;
                        } elseif($status == "Sakit"){
                            $status_badge = "S"; $class = "s"; $sakit++;
                        } else {
                            $status_badge = "A"; $class = "a"; $alpha++;
                        }
                    } else { $alpha++; }
                ?>
                <td class="<?= $class ?>"><?= $status_badge ?></td>
                <?php endforeach; ?>
                <td class="col-rekap"><?= $hadir ?></td>
                <td class="col-rekap"><?= $telat ?></td>
                <td class="col-rekap"><?= $alpha ?></td>
                <td class="col-rekap"><?= $izin ?></td>
                <td class="col-rekap"><?= $sakit ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
<?php
$html = ob_get_clean();
$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A3', 'landscape');
$dompdf->render();

if (ob_get_length()) ob_end_clean();
$dompdf->stream("Laporan_$kelas_nama.pdf", array("Attachment" => false));
exit();