<?php
require __DIR__.'/config/database.php';
require __DIR__.'/config/functions.php';
$token = trim($_GET['to'] ?? '');
$guestName = 'Tamu Undangan';
$guestId = null;
if ($token !== '') {
    $q = $db->prepare('SELECT id, guest_name FROM guests WHERE token = ? LIMIT 1');
    $q->bind_param('s', $token); $q->execute();
    if ($g = $q->get_result()->fetch_assoc()) { $guestName = $g['guest_name']; $guestId = (int)$g['id']; }
}
$title = get_setting($db,'site_title','Aurelia & Aditya | Wedding Invitation');
$bride = get_setting($db,'bride_name','Aurelia'); // Nama lengkap untuk halaman utama
$groom = get_setting($db,'groom_name','Aditya');   // Nama lengkap untuk halaman utama
$brideCover = get_setting($db,'bride_cover_name',$bride);
$groomCover = get_setting($db,'groom_cover_name',$groom);
$nameLength = mb_strlen(trim($bride.' '.$groom));
$nameLayoutClass = $nameLength > 42 ? ' names-extra-long' : ($nameLength > 27 ? ' names-long' : '');
$brideNameClass = mb_strlen(trim($bride)) > 30 ? ' name-extra-long' : (mb_strlen(trim($bride)) > 20 ? ' name-long' : '');
$groomNameClass = mb_strlen(trim($groom)) > 30 ? ' name-extra-long' : (mb_strlen(trim($groom)) > 20 ? ' name-long' : '');
$signatureNameClass = $nameLength > 42 ? ' signature-extra-long' : ($nameLength > 27 ? ' signature-long' : '');
$subtitle = get_setting($db,'hero_subtitle','A celebration of love');
$welcome = get_setting($db,'welcome_text','Dengan penuh rasa syukur, kami mengundang Anda untuk merayakan hari istimewa bersama kami.');
$quote = get_setting($db,'quote_text','Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan pasangan-pasangan untukmu.');
$quote_source = get_setting($db,'quote_source','QS. Ar-Rum: 21');
$bride_parent = get_setting($db,'bride_parent','Putri dari Bapak dan Ibu');
$groom_parent = get_setting($db,'groom_parent','Putra dari Bapak dan Ibu');
$bride_desc = get_setting($db,'bride_description','');
$groom_desc = get_setting($db,'groom_description','');
$story_title = get_setting($db,'story_title','A story written in the stars.');
$story_text = get_setting($db,'story_text','Dua perjalanan yang berbeda dipertemukan dalam satu cerita. Dari perkenalan sederhana, tumbuh rasa yang membawa kami pada keputusan untuk melangkah bersama.');
$event_date = get_setting($db,'event_date','2027-06-20T09:00');
$event_date_label = get_setting($db,'event_date_label','Minggu, 20 Juni 2027');
$akad_time = get_setting($db,'akad_time','08.00 WIB – selesai');
$reception_time = get_setting($db,'reception_time','11.00 – 14.00 WIB');
$venue = get_setting($db,'venue','The Glass House, Jakarta');
$address = get_setting($db,'address','Jl. Contoh No. 123, Jakarta');
$maps = get_setting($db,'maps_url','https://maps.google.com');
$closing_text = get_setting($db,'closing_text','Kehadiran dan doa restu Anda akan menjadi bagian yang berarti bagi kami.');
$music = trim(get_setting($db,'music_file','assets/music/wedding.mp3'));
$youtubeId = '';
if (preg_match('~(?:youtube\\.com/(?:watch\\?(?:.*&)?v=|embed/|shorts/)|youtu\\.be/)([A-Za-z0-9_-]{11})~', $music, $match)) {
    $youtubeId = $match[1];
}
$audioSource = $music;
if ($youtubeId !== '') {
    $audioSource = '';
} elseif (preg_match('~drive\\.google\\.com/file/d/([A-Za-z0-9_-]+)~', $music, $match)) {
    $audioSource = 'https://drive.google.com/uc?export=download&id='.$match[1];
} elseif (preg_match('~drive\\.google\\.com/open\\?id=([A-Za-z0-9_-]+)~', $music, $match)) {
    $audioSource = 'https://drive.google.com/uc?export=download&id='.$match[1];
}
$bank_label = get_setting($db,'bank_label','BCA · A/N Aurelia');
$bank_number = get_setting($db,'bank_number','1234567890');
$gallery = $db->query('SELECT image_url, caption FROM gallery WHERE is_active=1 ORDER BY sort_order,id');
$galleryRows = $gallery->fetch_all(MYSQLI_ASSOC);
$heroImage = get_setting($db,'hero_image','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=2200&q=88');
$brideImage = get_setting($db,'bride_image','https://images.unsplash.com/photo-1537633552985-df8429e8048b?auto=format&fit=crop&w=900&q=85');
$groomImage = get_setting($db,'groom_image','https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=85');
$storyImage = get_setting($db,'story_image','https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1100&q=85');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#f5f0e8">
<title><?=h($title)?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=3.6.0">
</head>
<body>
<audio id="weddingMusic" loop preload="none"><?php if($audioSource!==''): ?><source src="<?=h($audioSource)?>" type="audio/mpeg"><?php endif; ?></audio>
<?php if($youtubeId!==''): ?><div id="youtubeMusicPlayer" data-youtube-id="<?=h($youtubeId)?>" aria-hidden="true"></div><?php endif; ?>
<div class="cover" id="cover">
  <div class="cover-card">
    <span class="kicker">A CELEBRATION OF LOVE</span>
    <div class="cover-monogram"><?=h(mb_substr($brideCover,0,1))?><span>&</span><?=h(mb_substr($groomCover,0,1))?></div>
    <h1><?=h($brideCover)?><em>&</em><?=h($groomCover)?></h1>
    <div class="rule"></div>
    <p>Kepada Yth.</p><h2><?=h($guestName)?></h2>
    <p class="cover-note"><?=h($welcome)?></p>
    <button class="primary-button" id="openInvitation">Buka Undangan</button>
    <small>Dengan hormat, kami mengundang Anda untuk hadir.</small>
  </div>
</div>
<header class="site-header">
  <button class="sound-button vinyl-control" id="musicToggle" type="button" aria-label="Putar atau jeda musik" aria-pressed="false" title="Putar atau jeda musik">
    <span class="vinyl-record" aria-hidden="true"><span class="vinyl-label"></span></span>
    <span class="vinyl-caption">MUSIC</span>
  </button>
</header>
<main>
<section class="hero" id="home" style="--hero:url('<?=h($heroImage)?>')">
  <div class="hero-shade"></div><div class="hero-copy animate-in">
    <span class="kicker light"><?=h($subtitle)?></span>
    <h1 class="couple-names<?=h($nameLayoutClass)?>"><span class="name-part"><?=h($bride)?></span><span class="name-join">&</span><span class="name-part"><?=h($groom)?></span></h1>
    <p><?=h($welcome)?></p><div class="hero-date"><?=h($event_date_label)?></div>
    <a class="underlined-link" href="#event">Jelajahi undangan</a>
  </div>
  <div class="hero-caption">THE WEDDING DAY · <?=h($event_date_label)?></div>
</section>
<section class="intro-section section reveal"><span class="kicker">A MOMENT OF GRATITUDE</span><h2><?=h($quote)?></h2><p class="quote-source"><?=h($quote_source)?></p><span class="ornament">✳</span></section>
<section class="couple-section section" id="couple">
  <div class="section-title reveal"><span class="kicker">THE PEOPLE BEHIND THE STORY</span><h2>Memperkenalkan<br>kedua mempelai</h2><p>Dua hati, dua keluarga, dan satu langkah menuju masa depan.</p></div>
  <div class="couple-layout">
    <article class="person reveal"><div class="portrait"><img src="<?=h($brideImage)?>" alt="<?=h($bride)?>" loading="lazy"></div><span class="kicker">MEMPELAI WANITA</span><h3 class="person-name<?=h($brideNameClass)?>"><?=h($bride)?></h3><p><?=h($bride_desc)?></p><small><?=h($bride_parent)?></small></article>
    <div class="couple-separator reveal">&</div>
    <article class="person reveal"><div class="portrait"><img src="<?=h($groomImage)?>" alt="<?=h($groom)?>" loading="lazy"></div><span class="kicker">MEMPELAI PRIA</span><h3 class="person-name<?=h($groomNameClass)?>"><?=h($groom)?></h3><p><?=h($groom_desc)?></p><small><?=h($groom_parent)?></small></article>
  </div>
</section>
<section class="story-section section" id="story">
  <div class="story-photo reveal"><img src="<?=h($storyImage)?>" alt="Momen pasangan" loading="lazy"></div>
  <div class="story-copy reveal"><span class="kicker">OUR STORY</span><h2><?=h($story_title)?></h2><p><?=nl2br(h($story_text))?></p><div class="signature<?=h($signatureNameClass)?>"><span><?=h($bride)?></span><i>&</i><span><?=h($groom)?></span></div></div>
</section>
<section class="count-section section" data-date="<?=h(date('c',strtotime($event_date)))?>">
  <span class="kicker light">SAVE THE DATE</span><h2>Menuju hari bahagia</h2>
  <div class="countdown"><div><b id="days">00</b><span>HARI</span></div><div><b id="hours">00</b><span>JAM</span></div><div><b id="minutes">00</b><span>MENIT</span></div><div><b id="seconds">00</b><span>DETIK</span></div></div>
</section>
<section class="event-section section" id="event">
  <div class="section-title reveal"><span class="kicker">JOIN OUR CELEBRATION</span><h2>Hari yang kami nantikan</h2><p>Dengan penuh kebahagiaan, kami berharap Anda dapat hadir dan menjadi bagian dari perayaan ini.</p></div>
  <div class="event-cards"><article class="event-card reveal"><span class="event-index">01 / CEREMONY</span><h3>Akad Nikah</h3><p><?=h($event_date_label)?><br><?=h($akad_time)?></p><div class="fine-rule"></div><h4><?=h($venue)?></h4><p><?=h($address)?></p><a href="<?=h($maps)?>" target="_blank" rel="noopener" class="underlined-link">Lihat lokasi</a></article>
  <article class="event-card reveal"><span class="event-index">02 / RECEPTION</span><h3>Resepsi</h3><p><?=h($event_date_label)?><br><?=h($reception_time)?></p><div class="fine-rule"></div><h4><?=h($venue)?></h4><p><?=h($address)?></p><a href="<?=h($maps)?>" target="_blank" rel="noopener" class="underlined-link">Lihat lokasi</a></article></div>
</section>
<section class="gallery-section section" id="gallery"><div class="section-title reveal"><span class="kicker">FRAGMENTS OF OUR STORY</span><h2>Potongan cerita kami</h2></div><div class="gallery-grid"><?php foreach($galleryRows as $item):?><figure class="reveal"><img src="<?=h($item['image_url'])?>" alt="<?=h($item['caption'])?>" loading="lazy"><figcaption><?=h($item['caption'])?></figcaption></figure><?php endforeach;?></div></section>
<section class="gift-section section reveal"><span class="kicker">WITH LOVE, ALWAYS</span><h2>Tanda kasih</h2><p>Doa restu Anda merupakan hadiah yang paling berarti. Bagi yang ingin berbagi tanda kasih, dapat melalui informasi berikut.</p><div class="account-card"><span class="kicker"><?=h($bank_label)?></span><strong id="bankNumber"><?=h($bank_number)?></strong><button class="outline-button" id="copyBank">Salin nomor rekening</button></div></section>
<section class="rsvp-section section" id="rsvp"><div class="rsvp-intro reveal"><span class="kicker light">KINDLY RESPOND</span><h2>Konfirmasi<br>kehadiran</h2><p>Kami akan sangat berbahagia mengetahui apakah Anda dapat bergabung bersama kami.</p></div>
<form class="rsvp-form reveal" action="submit-rsvp.php" method="post"><input type="hidden" name="token" value="<?=h($token)?>"><label>Nama<input name="name" maxlength="150" value="<?=h($guestName!=='Tamu Undangan'?$guestName:'')?>" required></label><label>Kehadiran<select name="attendance" required><option value="">Pilih konfirmasi</option><option value="Hadir">Dengan senang hati, saya hadir</option><option value="Tidak hadir">Mohon maaf, saya tidak dapat hadir</option></select></label><label>Jumlah tamu<select name="pax"><option value="1">1 orang</option><option value="2">2 orang</option><option value="3">3 orang</option><option value="4">4 orang</option></select></label><label>Ucapan dan doa<textarea name="message" rows="3" maxlength="500" placeholder="Tuliskan pesan untuk kedua mempelai"></textarea></label><button class="light-button" type="submit">Kirim konfirmasi</button></form></section>
<section class="closing-section section reveal"><span class="kicker">WITH LOVE AND GRATITUDE</span><h2><?=h($closing_text)?></h2><div class="signature"><?=h($bride)?> & <?=h($groom)?></div></section>
</main>
<footer><?=h($title)?> <span>·</span> <?=h($event_date_label)?></footer>
<script src="assets/js/main.js"></script>
</body></html>
