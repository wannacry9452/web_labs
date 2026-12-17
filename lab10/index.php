<?php
require_once __DIR__ . '/functions.php';

$pdo = get_db_connection();
$selected_tag = isset($_GET['tag']) ? trim($_GET['tag']) : null;
$projects = get_all_projects($pdo, $selected_tag);
$tag_counts = count_projects_by_tag($pdo);
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Тэнгисболдын танилцуулга, ур чадвар болон веб төслүүд (Лаб 10 функцтэй хувилбар).">
<title>Г. Тэнгисболд | Портфолио (Лаб 10)</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Lora:wght@400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../lab9/style.css">
</head>

<body data-bs-spy="scroll" data-bs-target="#nav" data-bs-smooth-scroll="true" data-bs-root-margin="0px 0px -60%" tabindex="0">

<header class="topbar navbar fixed-top d-lg-none px-3">
  <span class="navbar-brand mb-0">G. TENGISBOLD</span>
  <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Цэс нээх">☰</button>
</header>

<aside class="offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Үндсэн цэс">
  <div class="offcanvas-header d-lg-none">
    <span></span>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Хаах"></button>
  </div>
  <div class="offcanvas-body">
    <a class="brand" href="#home" data-bs-dismiss="offcanvas" data-bs-target="#sidebar">G. T.<small>Lab 10 · Functions</small></a>
    <div class="rule"></div>
    <nav class="nav flex-column" id="nav">
      <a class="nav-link" href="#home" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"><i>❖</i>Нүүр</a>
      <a class="nav-link" href="#projects" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"><i>✎</i>Төслүүд</a>
      <a class="nav-link" href="#skills" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"><i>✦</i>Ур чадвар</a>
      <a class="nav-link" href="#hobbies" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"><i>♞</i>Хобби</a>
      <a class="nav-link" href="#contact" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"><i>✉</i>Холбоо барих</a>
      <a class="nav-link text-warning mt-3" href="admin.php" style="border: 1px dashed var(--gold); padding: 8px 12px; background: rgba(169,140,78,0.15);"><i>⚙</i>Лаб 10 Админ</a>
      <a class="nav-link mt-2" href="test_functions.php" style="border: 1px solid rgba(227,205,148,0.45); padding: 8px 12px; color: #e3cd94;"><i>⚗</i>Функц туршилт</a>
      <a class="nav-link mt-2" href="../lab9/index.php" style="border: 1px solid rgba(255,255,255,0.2); padding: 8px 12px;"><i>↩</i>Лаб 9 руу очих</a>
    </nav>
    <div class="side-foot">Лаб 9-тэй холбогдсон PHP функц хувилбар.</div>
  </div>
</aside>

<main>

<section id="home" class="hero">
  <div class="profile w-100">
    <div class="row align-items-center g-5">
      <div class="col-lg-4">
        <div class="frame"><img src="../lab9/images/zurag.jpg.jpg" alt="Г. Тэнгисболдын профайл зураг"></div>
      </div>
      <div class="col-lg-8">
        <span class="kicker">Сайн байна уу · Лаб 10 (PHP Functions)</span>
        <h1>Г. Тэнгисболд</h1>
        <div class="role">Ирээдүйн програм хангамжийн инженер</div>
        <dl class="info">
          <div><dt>Овог нэр</dt><dd>Г. Тэнгисболд</dd></div>
          <div><dt>Оюутны код</dt><dd>B251940059</dd></div>
          <div><dt>Их сургууль</dt><dd>Эрдэнэт цогцолбор их сургууль</dd></div>
          <div><dt>Анги / хөтөлбөр</dt><dd>Мэдээллийн технологи-2</dd></div>
          <div><dt>Нас</dt><dd>19</dd></div>
        </dl>
        <p class="intro">Энэ хуудас нь Лаб 9-ийн өгөгдлийн сантай шууд холбогдож, бүх үйлдлийг <code>functions.php</code> доторх бие даасан PHP функцүүдээр гүйцэтгэж байна.</p>
      </div>
    </div>
  </div>
</section>

<section id="projects">
  <div class="head">
    <span class="kicker">Сурч бүтээж буй нь</span>
    <h2>Миний төслүүд</h2>
    <p><code>get_all_projects()</code> болон <code>count_projects_by_tag()</code> функцээр Лаб 9 сангаас авлаа.</p>
    <div class="orn">❖</div>
  </div>

  <?php if (!empty($tag_counts)): ?>
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
      <a href="index.php#projects" class="btn btn-sm <?= empty($selected_tag) ? 'btn-dark' : 'btn-outline-secondary' ?>">
        Бүгд
      </a>
      <?php foreach ($tag_counts as $tc): ?>
        <a href="index.php?tag=<?= urlencode($tc['tag']) ?>#projects" class="btn btn-sm <?= $selected_tag === $tc['tag'] ? 'btn-dark' : 'btn-outline-secondary' ?>">
          <?= sanitize_input($tc['tag']) ?> (<?= (int)$tc['total'] ?>)
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <?php if (empty($projects)): ?>
      <div class="col-12 text-center py-5">
        <p class="text-muted">Сонгосон ангилалд төсөл олдсонгүй.</p>
        <a href="create.php" class="btn-view">Төсөл нэмэх</a>
      </div>
    <?php else: ?>
      <?php foreach ($projects as $item): ?>
        <div class="col-md-6 col-xl-4">
          <article class="okcard">
            <div class="ic"><?= sanitize_input($item['icon']) ?></div>
            <span class="tag"><?= sanitize_input($item['tag']) ?></span>
            <h3><?= sanitize_input($item['title']) ?></h3>
            <p><?= sanitize_input($item['summary']) ?></p>
            <div class="small text-muted mb-2"><?= sanitize_input(format_project_date($item['created_at'] ?? '')) ?></div>
            <button class="btn-view" data-bs-toggle="modal" data-bs-target="#m-p<?= (int)$item['id'] ?>">Дэлгэрэнгүй</button>
          </article>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<section id="skills">
  <div class="head"><span class="kicker">Мэдлэг, чадвар</span><h2>Ур чадвар</h2><p>Сурч байгаа болон эзэмшсэн зүйлс.</p><div class="orn">❖</div></div>
  <div class="row g-4">
    <div class="col-md-6 col-xl-4"><article class="okcard"><div class="ic">&lt;/&gt;</div><span class="tag">Technology</span><h3>Код бичих</h3><p>HTML, CSS, JavaScript, Python, C++, PHP хэлүүдийг ашиглана.</p><button class="btn-view" data-bs-toggle="modal" data-bs-target="#m-s1">Дэлгэрэнгүй</button></article></div>
    <div class="col-md-6 col-xl-4"><article class="okcard"><div class="ic">✦</div><span class="tag">Design</span><h3>UI/UX сонирхол</h3><p>Хэрэглэхэд хялбар, үзэмжтэй интерфэйс зохиох.</p><button class="btn-view" data-bs-toggle="modal" data-bs-target="#m-s2">Дэлгэрэнгүй</button></article></div>
    <div class="col-md-6 col-xl-4"><article class="okcard"><div class="ic">❖</div><span class="tag">Learning</span><h3>Суралцах чадвар</h3><p>Шинэ технологи судалж, туршиж, төсөл болгох.</p><button class="btn-view" data-bs-toggle="modal" data-bs-target="#m-s3">Дэлгэрэнгүй</button></article></div>
  </div>
</section>

<section id="hobbies">
  <div class="head"><span class="kicker">Чөлөөт цаг</span><h2>Хобби ба сонирхол</h2><p>Надад урам өгдөг зүйлс.</p><div class="orn">❖</div></div>
  <div class="row g-4">
    <div class="col-md-6 col-xl-4"><article class="okcard"><div class="ic">🏐</div><span class="tag">Sports &amp; Games</span><h3>Спорт</h3><p>Volleyball, Basketball, Esports.</p><button class="btn-view" data-bs-toggle="modal" data-bs-target="#m-h1">Дэлгэрэнгүй</button></article></div>
    <div class="col-md-6 col-xl-4"><article class="okcard"><div class="ic">♪</div><span class="tag">Creativity</span><h3>Дуу хөгжим, бүжиг</h3><p>Бүжиг, дуу хөгжимд дуртай.</p><button class="btn-view" data-bs-toggle="modal" data-bs-target="#m-h2">Дэлгэрэнгүй</button></article></div>
    <div class="col-md-6 col-xl-4"><article class="okcard"><div class="ic">✎</div><span class="tag">Art</span><h3>Зураг зурах</h3><p>Зураг зурж санаагаа дүрсэлдэг.</p><button class="btn-view" data-bs-toggle="modal" data-bs-target="#m-h3">Дэлгэрэнгүй</button></article></div>
  </div>
</section>

<section id="contact" class="contact">
  <div class="in">
    <div class="head"><span class="kicker">Холбоо тогтоё</span><h2>Надтай холбогдох</h2><p>Санал, асуулт эсвэл хамтран ажиллах санаа байвал холбогдоорой.</p><div class="orn">❖</div></div>
    <div class="row g-4">
      <div class="col-md-4"><a class="cc" href="mailto:wannacry9452@gmail.com"><div class="ci"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg></div><small>И-мэйл</small><b>wannacry9452@gmail.com</b></a></div>
      <div class="col-md-4"><a class="cc" href="tel:+97694523458"><div class="ci"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a1 1 0 01-1 1A16 16 0 014 5a1 1 0 011-1z"/></svg></div><small>Утас</small><b>9452 3458</b></a></div>
      <div class="col-md-4"><a class="cc" href="https://www.facebook.com/search/top?q=Gan%20Tengis" target="_blank" rel="noopener"><div class="ci"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 00-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5A.5.5 0 0114 8z"/></svg></div><small>Facebook</small><b>Gan Tengis</b></a></div>
    </div>
    <div class="copy">© 2026 Г. Тэнгисболд. Бүх эрх хуулиар хамгаалагдсан. · <a href="#home">Дээш буцах ↑</a></div>
  </div>
</section>

</main>

<?php foreach ($projects as $item): ?>
<?php
  $feature_lines = parse_project_list($item['features'] ?? '', "\n");
  $chip_list = parse_project_list($item['chips'] ?? '', ',');
?>
<div class="modal fade" id="m-p<?= (int)$item['id'] ?>" tabindex="-1" aria-labelledby="m-p<?= (int)$item['id'] ?>t" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Хаах"></button>
      <div class="mart"><?= sanitize_input($item['icon']) ?></div>
      <div class="modal-body">
        <span class="tag"><?= sanitize_input($item['tag']) ?></span>
        <h3 id="m-p<?= (int)$item['id'] ?>t"><?= sanitize_input($item['title']) ?></h3>
        <p><?= nl2br(sanitize_input($item['details'])) ?></p>

        <?php if (!empty($feature_lines)): ?>
          <ul>
            <?php foreach ($feature_lines as $line): ?>
              <li><?= sanitize_input($line) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if (!empty($chip_list)): ?>
          <div class="chips">
            <?php foreach ($chip_list as $chip): ?>
              <span><?= sanitize_input($chip) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="m-s1" tabindex="-1" aria-labelledby="m-s1t" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Хаах"></button><div class="mart">&lt;/&gt;</div><div class="modal-body"><span class="tag">Technology</span><h3 id="m-s1t">Код бичих</h3><p>Веб болон програмчлалын үндсэн хэлүүдийг анхан шатанд ашиглаж, жижиг төслүүд бүтээх чадвартай. Өдөр бүр шинэ зүйл сурч, дадлагаа нэмэгдүүлж байна.</p><ul><li>Веб хуудас бүтээх: HTML, CSS, JavaScript, PHP</li><li>Python болон C++ дээр суурь програмчлал</li><li>Хариу үйлдэлтэй (responsive) загвар</li></ul><div class="chips"><span>HTML</span><span>CSS</span><span>JavaScript</span><span>PHP</span><span>Python</span><span>C++</span></div></div></div></div></div>
<div class="modal fade" id="m-s2" tabindex="-1" aria-labelledby="m-s2t" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Хаах"></button><div class="mart">✦</div><div class="modal-body"><span class="tag">Design</span><h3 id="m-s2t">UI/UX сонирхол</h3><p>Вебсайтыг зөвхөн ажилладаг биш, харахад тааламжтай, ойлгомжтой байлгахыг эрмэлздэг. Өнгө, үсгийн хэв, зайны уялдааг анхаардаг.</p><ul><li>Өнгө ба үсгийн хэвийн сонголт</li><li>Байршил, зайны тэнцвэр</li><li>Хэрэглэгчийн туршлагад төвлөрөх</li></ul><div class="chips"><span>Wireframe</span><span>Typography</span><span>Responsive</span></div></div></div></div></div>
<div class="modal fade" id="m-s3" tabindex="-1" aria-labelledby="m-s3t" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Хаах"></button><div class="mart">❖</div><div class="modal-body"><span class="tag">Learning</span><h3 id="m-s3t">Суралцах чадвар</h3><p>Шинэ технологи, хэрэгслийг өөрөө судалж, жижиг туршилтаар баталгаажуулж, бодит төсөл болгон хөгжүүлдэг.</p><ul><li>Бие даан судлах</li><li>Алдаанаас суралцаж засах</li><li>Санаагаа төсөл болгох</li></ul><div class="chips"><span>Судалгаа</span><span>Дадлага</span><span>Тэвчээр</span></div></div></div></div></div>

<div class="modal fade" id="m-h1" tabindex="-1" aria-labelledby="m-h1t" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Хаах"></button><div class="mart">🏐</div><div class="modal-body"><span class="tag">Sports &amp; Games</span><h3 id="m-h1t">Спорт</h3><p>Волейбол, сагсан бөмбөг, мөн Esports-д сонирхолтой. Спорт нь багаар ажиллах, сахилга бат, тэмцэлдэх сэтгэлийг төлөвшүүлдэг гэж боддог.</p><ul><li>Волейбол, сагсан бөмбөгийн тоглолт</li><li>Esports тоглоом ба стратеги</li><li>Багийн ажиллагаа</li></ul><div class="chips"><span>Volleyball</span><span>Basketball</span><span>Esports</span></div></div></div></div></div>
<div class="modal fade" id="m-h2" tabindex="-1" aria-labelledby="m-h2t" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Хаах"></button><div class="mart">♪</div><div class="modal-body"><span class="tag">Creativity</span><h3 id="m-h2t">Дуу хөгжим, бүжиг</h3><p>Хөгжим сонсох, бүжиглэх нь амьдралд хөг аялгуу оруулдаг. Бүтээлч сэтгэлгээг хөгжүүлдэг чухал сонирхол.</p><ul><li>Бүжиг</li><li>Дуу хөгжим сонсох, сурах</li><li>Тайзан дээр өөртөө итгэх чадвар</li></ul><div class="chips"><span>Бүжиг</span><span>Хөгжим</span></div></div></div></div></div>
<div class="modal fade" id="m-h3" tabindex="-1" aria-labelledby="m-h3t" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Хаах"></button><div class="mart">✎</div><div class="modal-body"><span class="tag">Art</span><h3 id="m-h3t">Зураг зурах</h3><p>Санаа, мэдрэмжээ зургаар илэрхийлдэг. Энэ нь вебийн дизайн хийхэд өнгө, бүтцийн мэдрэмжийг өгдөг.</p><ul><li>Үзэг, харандаагаар ноорог</li><li>Өнгө, хэлбэрийн мэдрэмж</li><li>Дизайнд хэрэглэх санаа</li></ul><div class="chips"><span>Зураг</span><span>Дизайн</span></div></div></div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
