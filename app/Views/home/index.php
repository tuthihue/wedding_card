<?php
$galleryDir = __DIR__ . '/../../../public/assets/images/gallery';
if (!is_dir($galleryDir)) {
    $galleryDir = __DIR__ . '/../../../assets/images/gallery';
}
$photos = glob($galleryDir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];
$photoUrls = array_map(fn($p) => BASE_URL . '/assets/images/gallery/' . basename($p), $photos);
$heroPhotos = array_slice(array_values(array_filter($photoUrls, fn($url) => !str_contains(strtolower($url), 'copygiu'))), 0, 3);
$coverPath = BASE_URL . '/assets/images/cover/cover.jpg';
$heroPhotos = $heroPhotos ?: [$coverPath];
$musicPath = BASE_URL . '/assets/music/wedding.mp3';
$csrf = $_SESSION['csrf'] ?? '';
$success = $_SESSION['wish_success'] ?? '';
$error = $_SESSION['wish_error'] ?? '';
unset($_SESSION['wish_success'], $_SESSION['wish_error']);

$forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
$scheme = str_contains($forwardedProto, 'https') || ($_SERVER['HTTPS'] ?? '') === 'on'
    ? 'https'
    : ($_SERVER['REQUEST_SCHEME'] ?? 'http');
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$siteUrl = $scheme . '://' . $host;
$basePath = rtrim(BASE_URL, '/');
$canonicalUrl = $siteUrl . ($basePath === '' ? '/' : $basePath . '/');
$socialImagePath = $basePath . '/assets/images/cover/social-preview.jpg';
$socialImageUrl = $siteUrl . $socialImagePath . '?v=2';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ngọc Bích & Trường Thanh | Thiệp mời hôn lễ</title>
  <meta name="description" content="Trân trọng kính mời quý khách đến chung vui trong ngày thành hôn của Maria Nguyễn Thị Ngọc Bích và Giuse Nguyễn Trường Thanh.">
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">
  <meta property="og:title" content="Ngọc Bích & Trường Thanh | Thiệp mời hôn lễ">
  <meta property="og:description" content="Một lời mời trân trọng, một ngày vui đáng nhớ.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
  <meta property="og:site_name" content="Thiệp cưới Ngọc Bích & Trường Thanh">
  <meta property="og:locale" content="vi_VN">
  <meta property="og:image" content="<?= htmlspecialchars($socialImageUrl) ?>">
  <meta property="og:image:secure_url" content="<?= htmlspecialchars($socialImageUrl) ?>">
  <meta property="og:image:alt" content="Ngọc Bích và Trường Thanh - Thiệp mời hôn lễ">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Ngọc Bích & Trường Thanh | Thiệp mời hôn lễ">
  <meta name="twitter:description" content="Một lời mời trân trọng, một ngày vui đáng nhớ.">
  <meta name="twitter:image" content="<?= htmlspecialchars($socialImageUrl) ?>">
  <meta name="twitter:image:alt" content="Ngọc Bích và Trường Thanh - Thiệp mời hôn lễ">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="#top">B <span>&</span> T</a><button class="music-toggle" id="musicToggle" type="button" aria-label="Bật hoặc tắt nhạc">♫ <span>Nhạc</span></button></header>
<main id="top">
<section class="hero">
  <div class="hero-photo" style="background-image:url('<?= htmlspecialchars($coverPath) ?>')"></div>
  <div class="hero-shade"></div>
  <div class="hero-collage" aria-hidden="true">
    <?php foreach ($heroPhotos as $url): ?><img class="hero-photo-card" src="<?= htmlspecialchars($url) ?>" alt="" fetchpriority="high"><?php endforeach; ?>
  </div>
  <div class="hero-content reveal">
    <p class="eyebrow light">SAVE THE DATE · 23.01.2027</p>
    <p class="script light">We are getting married</p>
    <h1>Ngọc Bích <i>&</i><br>Trường Thanh</h1>
    <p class="hero-sub">Một hành trình mới, bắt đầu từ yêu thương.</p>
    <a class="button button-light" href="#invitation">Mở lời mời <span>↓</span></a>
  </div>
  <div class="hero-bottom">WITH LOVE, ALWAYS</div>
</section>

<section class="intro section" id="invitation">
  <div class="ornament">✧</div>
  <p class="eyebrow">THE WEDDING INVITATION</p>
  <h2>Trân trọng kính mời</h2>
  <p class="lead">Bằng tất cả niềm vui và lòng biết ơn, chúng mình mong được đón tiếp bạn đến chung vui trong ngày đặc biệt của hai gia đình.</p>
  <div class="couple-names"><span>Maria</span><strong>Nguyễn Thị Ngọc Bích</strong><em>&</em><span>Giuse</span><strong>Nguyễn Trường Thanh</strong></div>
  <div class="date-line"><span>22 — 23</span><small>THÁNG 01 · 2027</small></div>
  <p class="muted">Sự hiện diện của bạn là niềm vui và vinh hạnh đối với gia đình chúng mình.</p>
</section>

<section class="countdown-section">
  <div class="countdown-bg"></div><div class="countdown-inner reveal">
    <p class="eyebrow light">COUNTING DOWN TO OUR BIG DAY</p><h2>Ngày chung đôi</h2>
    <div class="countdown" id="countdown" data-date="2027-01-23T11:00:00+07:00">
      <div><strong id="days">--</strong><span>Ngày</span></div><i>:</i><div><strong id="hours">--</strong><span>Giờ</span></div><i>:</i><div><strong id="minutes">--</strong><span>Phút</span></div><i>:</i><div><strong id="seconds">--</strong><span>Giây</span></div>
    </div>
    <p>23.01.2027 · 11:00 AM</p>
  </div>
</section>

<section class="section schedule" id="schedule">
  <p class="eyebrow">WEDDING DETAILS</p><h2>Ngày vui của chúng mình</h2>
  <p class="lead">Hai dấu mốc yêu thương, rất mong có bạn đồng hành.</p>
  <div class="event-grid">
    <article class="event-card reveal">
      <div class="event-number">01</div><p class="eyebrow">THỨ SÁU · 22.01.2027</p>
      <h3>Thánh lễ hôn phối</h3><div class="event-time">19:00</div>
      <p>Thánh đường Giáo xứ Tân Hòa</p>
      <a class="text-link" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Th%C3%A1nh+%C4%91%C6%B0%E1%BB%9Dng+Gi%C3%A1o+x%E1%BB%A9+T%C3%A2n+H%C3%B2a+%C4%90%E1%BA%AFk+L%E1%BA%AFk">Xem bản đồ ↗</a>
    </article>
    <article class="event-card reveal">
      <div class="event-number">02</div><p class="eyebrow">THỨ BẢY · 23.01.2027</p>
      <h3>Tiệc cưới</h3><div class="event-time">11:00</div>
      <p>Nhà hàng tiệc cưới Yến Lan<br>Thôn 5 – Xã Ea Ktur – Tỉnh Đắk Lắk</p>
      <a class="text-link" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Nh%C3%A0+h%C3%A0ng+ti%E1%BB%87c+c%C6%B0%E1%BB%9Bi+Y%E1%BA%BFn+Lan%2C+Ea+Ktur%2C+%C4%90%E1%BA%AFk+L%E1%BA%AFk">Xem bản đồ ↗</a>
    </article>
  </div>
</section>

<section class="gallery-section section" id="gallery">
  <p class="eyebrow">OUR MEMORIES</p><h2>Những khoảnh khắc yêu thương</h2>
  <p class="lead">Một vài mảnh ghép nhỏ trên hành trình của chúng mình.</p>
  <?php if ($photoUrls): ?>
  <div class="gallery-grid">
    <?php foreach ($photoUrls as $i => $url): ?>
      <button class="gallery-item reveal" type="button" data-index="<?= $i ?>" aria-label="Xem ảnh <?= $i + 1 ?>"><img loading="lazy" src="<?= htmlspecialchars($url) ?>" alt="Ảnh cưới Ngọc Bích và Trường Thanh"></button>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="photo-placeholder"><span>♡</span><p>Album ảnh cưới đang được chuẩn bị</p><small>Ảnh sẽ được cập nhật tại thư mục public/assets/images/gallery</small></div>
  <?php endif; ?>
</section>

<section class="location-section section" id="location">
  <p class="eyebrow">LOCATION & DIRECTIONS</p><h2>Hẹn gặp bạn nhé</h2>
  <div class="location-card reveal">
    <div class="location-copy"><span class="location-icon">⌖</span><h3>Nhà hàng tiệc cưới Yến Lan</h3><p>Thôn 5 – Xã Ea Ktur – Tỉnh Đắk Lắk</p><a class="button" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Nh%C3%A0+h%C3%A0ng+ti%E1%BB%87c+c%C6%B0%E1%BB%9Bi+Y%E1%BA%BFn+Lan%2C+Ea+Ktur%2C+%C4%90%E1%BA%AFk+L%E1%BA%AFk">Chỉ đường trên Google Maps ↗</a></div>
    <div class="map-frame"><iframe title="Bản đồ khu vực nhà hàng Yến Lan" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=Nh%C3%A0%20h%C3%A0ng%20ti%E1%BB%87c%20c%C6%B0%E1%BB%9Bi%20Y%E1%BA%BFn%20Lan%2C%20Ea%20Ktur%2C%20%C4%90%E1%BA%AFk%20L%E1%BA%AFk&t=&z=14&ie=UTF8&iwloc=&output=embed"></iframe></div>
  </div>
  <p class="far-note">Quý khách ở xa cần hỗ trợ hướng dẫn đường đi hoặc đặt xe, vui lòng liên hệ gia đình cô dâu chú rể để được hỗ trợ chu đáo.</p>
</section>

<section class="wishes-section section" id="wishes">
  <p class="eyebrow">GUESTBOOK</p><h2>Gửi lời chúc đến chúng mình</h2><p class="lead">Những lời chúc yêu thương sẽ là món quà thật đẹp trong ngày vui này.</p>
  <?php if ($success): ?><p class="form-success form-message"><?= htmlspecialchars($success) ?></p><?php endif; ?>
  <?php if ($error): ?><p class="form-error form-message"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <h3 class="wish-list-title">Lời chúc từ quý khách</h3>
  <div class="wish-list">
    <?php foreach ($wishes as $wish): ?>
      <article class="wish-card"><span class="wish-heart">♡</span><strong><?= htmlspecialchars($wish['nickname']) ?></strong><p><?= nl2br(htmlspecialchars($wish['message'])) ?></p></article>
    <?php endforeach; ?>
    <?php if (!$wishes): ?><p class="muted">Hãy là người đầu tiên gửi lời chúc nhé!</p><?php endif; ?>
  </div>
  <form class="wish-form" method="post" action="<?= BASE_URL ?>/wish">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
    <label class="trap">Website <input name="website" tabindex="-1" autocomplete="off"></label>
    <label>Biệt danh của bạn<input name="nickname" maxlength="40" required placeholder="Ví dụ: Bé Na, Anh Minh..."></label>
    <label>Lời chúc<textarea name="message" rows="4" maxlength="500" required placeholder="Gửi đôi bạn vài lời chúc thật dễ thương nhé..."></textarea></label>
    <button class="button" type="submit">Gửi lời chúc ♡</button>
  </form>
</section>

<section class="closing"><p class="script">Thank you for being part of our story</p><h2>Ngọc Bích <i>&</i> Trường Thanh</h2><p>Hẹn gặp bạn trong ngày vui của chúng mình!</p><span>♡</span></section>
</main>
<footer>MADE WITH LOVE · 23.01.2027</footer>
<audio id="weddingMusic" loop preload="none" src="<?= htmlspecialchars($musicPath) ?>"></audio>
<div class="lightbox" id="lightbox" aria-hidden="true"><button class="lightbox-close" type="button" aria-label="Đóng">×</button><button class="lightbox-prev" type="button" aria-label="Ảnh trước">‹</button><img id="lightboxImage" alt="Ảnh cưới phóng to"><button class="lightbox-next" type="button" aria-label="Ảnh tiếp theo">›</button><span class="lightbox-count" id="lightboxCount"></span></div>
<script>window.WEDDING_PHOTOS = <?= json_encode($photoUrls, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;</script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
