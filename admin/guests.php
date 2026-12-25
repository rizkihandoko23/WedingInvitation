<?php
require __DIR__.'/auth.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();

    if(isset($_POST['add'])){
        $name=trim($_POST['guest_name']??'');
        if($name!==''){
            $token=bin2hex(random_bytes(16));
            $s=$db->prepare('INSERT INTO guests(guest_name,token) VALUES(?,?)');
            $s->bind_param('ss',$name,$token);
            $s->execute();
        }
    }elseif(isset($_POST['delete'])){
        $id=(int)$_POST['delete'];
        $s=$db->prepare('DELETE FROM guests WHERE id=?');
        $s->bind_param('i',$id);
        $s->execute();
    }elseif(isset($_POST['delete_all'])){
        // RSVP history is retained; the FK sets guest_id to NULL.
        $db->query('DELETE FROM guests');
    }elseif(isset($_POST['import']) && is_uploaded_file($_FILES['csv']['tmp_name']??'')){
        $f=fopen($_FILES['csv']['tmp_name'],'r');
        $first=true;
        while(($row=fgetcsv($f))!==false){
            $name=trim($row[0]??'');
            if($first && strtolower($name)==='nama'){$first=false;continue;}
            $first=false;
            if($name!==''){
                $token=bin2hex(random_bytes(16));
                $s=$db->prepare('INSERT INTO guests(guest_name,token) VALUES(?,?)');
                $s->bind_param('ss',$name,$token);
                $s->execute();
            }
        }
        fclose($f);
    }
    header('Location: guests.php');
    exit;
}

$rows=$db->query('SELECT * FROM guests ORDER BY id DESC');
$guestCount=$rows->num_rows;
$base=(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off'?'https':'http').'://'.$_SERVER['HTTP_HOST'].rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])),'/\\').'/';
$bulkGuests=[];
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar Tamu</title><link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<aside class="sidebar">
<a class="admin-logo" href="index.php">W<span>/</span>W <small>WEDDING STUDIO</small></a>
<div class="side-label">MENU UTAMA</div>
<a href="index.php">Ringkasan</a><a href="settings.php">Konten undangan</a><a class="active" href="guests.php">Daftar tamu</a>
<a href="rsvps.php">Konfirmasi kehadiran</a><a href="gallery.php">Galeri foto</a><a href="account.php">Akun admin</a><a href="logout.php">Keluar</a>
</aside>
<main class="dashboard">
<header class="dash-header">
<div><span class="admin-kicker">GUEST LIST</span><h1>Daftar tamu.</h1><p>Setiap tamu memiliki tautan undangan personal.</p></div>
<a class="admin-button small" href="index.php">Kembali</a>
</header>
<div class="two-panels">
<section class="admin-panel"><h2>Tambah satu tamu</h2>
<form method="post" class="stack-form"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
<input name="guest_name" placeholder="Nama tamu" required><button class="admin-button" name="add">Tambahkan tamu</button></form>
</section>
<section class="admin-panel"><h2>Impor daftar CSV</h2><p>Gunakan file CSV dengan satu kolom nama. Baris pertama dapat berisi judul Nama.</p>
<form method="post" enctype="multipart/form-data" class="stack-form"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
<input type="file" name="csv" accept=".csv" required><button class="admin-button" name="import">Impor tamu</button></form>
<a class="inline-link" href="../sample-guests.csv">Unduh contoh CSV</a>
</section>
</div>

<section class="admin-panel">
<div class="panel-title"><h2>Semua tamu</h2><span><?=$guestCount?> orang</span></div>
<?php if($guestCount>0): ?>
<div class="guest-bulk-toolbar">
<div><strong>Kirim undangan ke semua tamu</strong><p>Jalankan antrean WhatsApp. Setiap tautan akan dibuka satu per satu agar pesan personal dan penerima tetap terkontrol.</p></div>
<button class="admin-button" type="button" id="startBulkWhatsapp">Kirim semua ke WhatsApp</button>
</div>
<div class="bulk-progress" id="bulkProgress" hidden>
<div class="bulk-progress-top"><strong id="bulkProgressLabel">Siap mengirim</strong><span id="bulkProgressCount"></span></div>
<div class="bulk-progress-track"><span id="bulkProgressBar"></span></div>
<p id="bulkProgressHint">Klik tombol berikutnya untuk membuka chat WhatsApp. Tekan Kirim di WhatsApp, lalu kembali ke halaman ini.</p>
<button class="admin-button" type="button" id="nextBulkWhatsapp">Buka WhatsApp tamu pertama</button>
<button class="text-button" type="button" id="resetBulkWhatsapp">Batalkan antrean</button>
</div>
<?php endif; ?>
<div class="guest-danger-zone">
<div><strong>Hapus seluruh daftar tamu</strong><p>Menghapus semua nama dan tautan undangan personal. Riwayat RSVP tetap tersimpan.</p></div>
<form method="post" onsubmit="return confirm('PERINGATAN: Hapus SEMUA daftar tamu? Tindakan ini tidak dapat dibatalkan. Riwayat RSVP tetap disimpan.')">
<input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
<button class="delete-all-button" name="delete_all" value="1" <?=$guestCount===0?'disabled':''?>>Hapus semua daftar tamu</button>
</form>
</div>
<div class="table-scroll"><table><thead><tr><th>Nama</th><th>Token</th><th>Tautan personal</th><th>Bagikan</th><th></th></tr></thead><tbody>
<?php while($r=$rows->fetch_assoc()):
    $url=$base.'?to='.$r['token'];
    $msg='Yth. '.$r['guest_name'].', kami mengundang Anda. '.$url;
    $bulkGuests[]=['name'=>$r['guest_name'],'url'=>$url,'message'=>$msg];
?>
<tr><td><?=h($r['guest_name'])?></td><td><code><?=h($r['token'])?></code></td>
<td><a href="<?=h($url)?>" target="_blank" rel="noopener">Lihat undangan</a></td>
<td><a href="https://wa.me/?text=<?=urlencode($msg)?>" target="_blank" rel="noopener">Bagikan WhatsApp</a></td>
<td><form method="post" onsubmit="return confirm('Hapus tamu ini?')"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><button class="delete-button" name="delete" value="<?=$r['id']?>">Hapus</button></form></td></tr>
<?php endwhile; ?>
</tbody></table></div>
</section>
</main>
<script>
const bulkGuests = <?=json_encode($bulkGuests, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
(() => {
  const start = document.getElementById('startBulkWhatsapp');
  const panel = document.getElementById('bulkProgress');
  const next = document.getElementById('nextBulkWhatsapp');
  const reset = document.getElementById('resetBulkWhatsapp');
  if (!start || !panel || !next) return;
  let current = 0;
  const label = document.getElementById('bulkProgressLabel');
  const count = document.getElementById('bulkProgressCount');
  const bar = document.getElementById('bulkProgressBar');
  const hint = document.getElementById('bulkProgressHint');

  function update(){
    const total = bulkGuests.length;
    count.textContent = `${Math.min(current,total)} / ${total}`;
    bar.style.width = `${total ? (current/total)*100 : 0}%`;
    if(current >= total){
      label.textContent = 'Semua chat sudah dibuka';
      hint.textContent = 'Antrean selesai. Pastikan setiap pesan sudah benar-benar dikirim dari aplikasi WhatsApp.';
      next.disabled = true;
      next.textContent = 'Antrean selesai';
    } else {
      label.textContent = `Berikutnya: ${bulkGuests[current].name}`;
      hint.textContent = current === 0
        ? 'Klik tombol di bawah untuk membuka chat WhatsApp pertama. Periksa pesan dan tekan Kirim di WhatsApp.'
        : 'Setelah mengirim pesan di WhatsApp, kembali ke halaman ini lalu klik tombol untuk membuka chat berikutnya.';
      next.disabled = false;
      next.textContent = current === 0 ? 'Buka WhatsApp tamu pertama' : `Buka WhatsApp tamu berikutnya (${current+1}/${total})`;
    }
  }
  start.addEventListener('click', () => {
    current = 0;
    panel.hidden = false;
    panel.scrollIntoView({behavior:'smooth',block:'center'});
    update();
  });
  next.addEventListener('click', () => {
    if(current >= bulkGuests.length) return;
    const guest = bulkGuests[current];
    const waUrl = 'https://wa.me/?text=' + encodeURIComponent(guest.message);
    window.open(waUrl, '_blank', 'noopener');
    current++;
    update();
  });
  reset.addEventListener('click', () => {
    current = 0;
    panel.hidden = true;
    update();
  });
})();
</script>
</body></html>
