<?php require_once 'header.php'; ?>
<?php require_once 'sidebar.php'; ?>

<?php
// ===== DATA 20 STRATEGY CARD GAMES =====
// Harga di bawah ialah harga contoh. 


$products = [
    ['id' => 'CG001', 'name' => 'UNO Classic', 'category' => 'Family & Classic', 'price' => 25.00, 'players' => '2-10', 'age' => '7+', 'time' => '30 min', 'tag' => 'Best Seller', 'color' => 'danger', 'desc' => 'Permainan kad klasik yang mudah dipelajari dan menyeronokkan.', 'img' => 'images/1_UnoBiasa.jpg'],
    ['id' => 'CG002', 'name' => 'UNO No Mercy', 'category' => 'Party', 'price' => 35.00, 'players' => '2-6', 'age' => '7+', 'time' => '30 min', 'tag' => 'Extra Challenge', 'color' => 'dark', 'desc' => 'Versi UNO yang lebih mencabar dengan hukuman kad yang lebih besar.', 'img' => 'images/2_UnoNoMercy.jpg'],
    ['id' => 'CG003', 'name' => 'UNO Flip', 'category' => 'Strategy', 'price' => 32.00, 'players' => '2-10', 'age' => '7+', 'time' => '30 min', 'tag' => 'Popular', 'color' => 'primary', 'desc' => 'Flip kad untuk mengubah permainan daripada Light Side ke Dark Side.', 'img' => 'images/3_UnoFlip.jpg'],
    ['id' => 'CG004', 'name' => 'Old Maid', 'category' => 'Family & Classic', 'price' => 12.00, 'players' => '2-6', 'age' => '4+', 'time' => '15 min', 'tag' => 'Family Pick', 'color' => 'success', 'desc' => 'Elakkan daripada menjadi pemain terakhir yang memegang Old Maid.', 'img' => 'images/4_OldMaid.jpg'],
    ['id' => 'CG005', 'name' => 'Snap', 'category' => 'Speed & Reaction', 'price' => 10.00, 'players' => '2-6', 'age' => '4+', 'time' => '10 min', 'tag' => 'Quick Game', 'color' => 'warning', 'desc' => 'Perhatikan kad dan bertindak pantas apabila simbol yang sama muncul.', 'img' => 'images/5_Snap.jpg'],
    ['id' => 'CG006', 'name' => 'Happy Families', 'category' => 'Family & Classic', 'price' => 15.00, 'players' => '2-6', 'age' => '4+', 'time' => '20 min', 'tag' => 'Family Pick', 'color' => 'success', 'desc' => 'Kumpulkan set ahli keluarga yang lengkap untuk menang.', 'img' => 'images/6_HappyFamilies.jpg'],
    ['id' => 'CG007', 'name' => 'Donkey', 'category' => 'Party', 'price' => 10.00, 'players' => '3-8', 'age' => '4+', 'time' => '15 min', 'tag' => 'Party Fun', 'color' => 'warning', 'desc' => 'Permainan kad santai yang menguji fokus dan kepantasan pemain.', 'img' => 'images/7_Donkey.jpg'],
    ['id' => 'CG008', 'name' => 'Exploding Kittens', 'category' => 'Party', 'price' => 49.90, 'players' => '2-5', 'age' => '7+', 'time' => '15 min', 'tag' => 'Best Seller', 'color' => 'danger', 'desc' => 'Gunakan kad khas, elak kad Exploding Kitten dan singkirkan lawan.', 'img' => 'images/8_ExplodingKittens.jpg'],
    ['id' => 'CG009', 'name' => 'Monopoly Deal', 'category' => 'Strategy', 'price' => 39.90, 'players' => '2-5', 'age' => '8+', 'time' => '15-20 min', 'tag' => 'Strategic Pick', 'color' => 'primary', 'desc' => 'Kumpulkan set hartanah dan gunakan kad tindakan untuk menang.', 'img' => 'images/9_MonopolyDeal.jpg'],
    ['id' => 'CG010', 'name' => 'Sushi Go Party!', 'category' => 'Set Collection', 'price' => 59.90, 'players' => '2-8', 'age' => '8+', 'time' => '20 min', 'tag' => 'Fan Favourite', 'color' => 'success', 'desc' => 'Pilih kombinasi kad sushi terbaik untuk mengumpul mata tertinggi.', 'img' => 'images/10_SushiGoParty.jpg'],
    ['id' => 'CG011', 'name' => 'Skull', 'category' => 'Bluffing & Deduction', 'price' => 45.00, 'players' => '3-6', 'age' => '10+', 'time' => '15-30 min', 'tag' => 'Mind Games', 'color' => 'dark', 'desc' => 'Baca gerak-geri lawan, membuat taruhan dan elakkan tengkorak.', 'img' => 'images/11_Skull.jpg'],
    ['id' => 'CG012', 'name' => 'Love Letter', 'category' => 'Bluffing & Deduction', 'price' => 35.00, 'players' => '2-6', 'age' => '10+', 'time' => '20 min', 'tag' => 'Compact Game', 'color' => 'danger', 'desc' => 'Gunakan kebolehan watak dan strategi untuk menghantar surat kepada puteri.', 'img' => 'images/12_LoveLetter.jpg'],
    ['id' => 'CG013', 'name' => 'The Mind', 'category' => 'Cooperative', 'price' => 39.90, 'players' => '2-4', 'age' => '8+', 'time' => '15 min', 'tag' => 'Teamwork', 'color' => 'info', 'desc' => 'Bekerjasama menyusun kad mengikut nombor tanpa berkomunikasi.', 'img' => 'images/13_TheMind.jpg'],
    ['id' => 'CG014', 'name' => 'Taco Cat Goat Cheese Pizza', 'category' => 'Speed & Reaction', 'price' => 39.90, 'players' => '2-8', 'age' => '8+', 'time' => '10-15 min', 'tag' => 'Party Favourite', 'color' => 'warning', 'desc' => 'Sebut perkataan mengikut turutan dan bertindak pantas apabila sepadan.', 'img' => 'images/14_TacOCatGoatCheesePizza.jpg'],
    ['id' => 'CG015', 'name' => 'SCOUT', 'category' => 'Strategy', 'price' => 49.90, 'players' => '2-5', 'age' => '9+', 'time' => '20 min', 'tag' => 'Strategy Pick', 'color' => 'primary', 'desc' => 'Susun strategi menggunakan kad yang tidak boleh disusun semula.', 'img' => 'images/15_SCout.jpg'],
    ['id' => 'CG016', 'name' => 'Skyjo', 'category' => 'Strategy', 'price' => 55.00, 'players' => '2-8', 'age' => '8+', 'time' => '30 min', 'tag' => 'Popular', 'color' => 'primary', 'desc' => 'Kurangkan jumlah mata dengan membuat pilihan kad yang bijak.', 'img' => 'images/16_Skyjo.jpg'],
    ['id' => 'CG017', 'name' => 'The Game', 'category' => 'Cooperative', 'price' => 39.90, 'players' => '1-5', 'age' => '8+', 'time' => '20 min', 'tag' => 'Teamwork', 'color' => 'info', 'desc' => 'Bekerjasama meletakkan kad mengikut susunan nombor yang betul.', 'img' => 'images/17_TheGame.jpg'],
    ['id' => 'CG018', 'name' => 'Phase 10', 'category' => 'Set Collection', 'price' => 35.00, 'players' => '2-6', 'age' => '7+', 'time' => '45-60 min', 'tag' => 'Classic Choice', 'color' => 'success', 'desc' => 'Lengkapkan sepuluh fasa dengan kombinasi kad yang diperlukan.', 'img' => 'images/18_Phase10.jpg'],
    ['id' => 'CG019', 'name' => 'Dobble', 'category' => 'Speed & Reaction', 'price' => 45.00, 'players' => '2-8', 'age' => '6+', 'time' => '15 min', 'tag' => 'Quick Game', 'color' => 'warning', 'desc' => 'Cari simbol yang sama antara dua kad secepat mungkin.', 'img' => 'images/19_Dobble.jpg'],
    ['id' => 'CG020', 'name' => 'Big Two', 'category' => 'Strategy', 'price' => 15.00, 'players' => '2-4', 'age' => '8+', 'time' => '20-30 min', 'tag' => 'Classic Card Game', 'color' => 'dark', 'desc' => 'Lepaskan semua kad dengan kombinasi dan susunan yang strategik.', 'img' => 'images/20_BigTwo.jpg'],
];

$slides = [
    ['title' => 'PLAY SMART. WIN BIG.', 'text' => 'Terokai koleksi strategy card games untuk setiap jenis pemain.', 'color' => 'danger', 'img' => 'images/18_Phase10.jpg'],
    ['title' => 'GAME NIGHT STARTS HERE', 'text' => 'Meriahkan masa bersama keluarga dan rakan-rakan.', 'color' => 'primary', 'img' => 'images/8_ExplodingKittens.jpg'],
    ['title' => 'FIND YOUR NEXT FAVOURITE', 'text' => 'Daripada permainan santai hingga strategi yang mencabar.', 'color' => 'success', 'img' => 'images/10_SushiGoParty.jpg'],
];

$categories = [
    ['name' => 'Strategy', 'icon' => 'bi-lightbulb-fill', 'color' => 'primary', 'desc' => 'Rancang langkah dan kalahkan lawan.'],
    ['name' => 'Party', 'icon' => 'bi-people-fill', 'color' => 'danger', 'desc' => 'Pilihan terbaik untuk game night.'],
    ['name' => 'Family & Classic', 'icon' => 'bi-house-heart-fill', 'color' => 'success', 'desc' => 'Permainan santai untuk semua.'],
    ['name' => 'Bluffing & Deduction', 'icon' => 'bi-incognito', 'color' => 'dark', 'desc' => 'Uji keyakinan dan kebolehan membaca lawan.'],
    ['name' => 'Speed & Reaction', 'icon' => 'bi-lightning-charge-fill', 'color' => 'warning', 'desc' => 'Siapa paling pantas, dia berpeluang menang.'],
    ['name' => 'Cooperative', 'icon' => 'bi-person-hearts', 'color' => 'info', 'desc' => 'Bekerjasama untuk mencapai kemenangan.'],
    ['name' => 'Set Collection', 'icon' => 'bi-grid-3x3-gap-fill', 'color' => 'secondary', 'desc' => 'Kumpul kombinasi kad untuk mata tertinggi.'],
];

$colors = ['danger', 'primary', 'success', 'warning'];
?>

<div class="col bg-light">

    <!-- Mobile Header: dikekalkan, tidak mengubah sidebar -->
    <div id="myBurger" class="p-3 d-lg-none text-white bg-dark">
        <a href="#" class="text-white text-decoration-none" data-bs-toggle="offcanvas" data-bs-target="#mySidebar">
            <i class="bi bi-list fs-4"></i>
            <h5 class="ms-2 d-inline">Bun Chick's</h5>
        </a>
    </div>

    <div class="p-3 p-md-4">

        <!-- HERO SECTION -->
        <section class="bg-dark text-white rounded-4 overflow-hidden shadow mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-lg-7">
                    <div class="p-4 p-md-5">
                        <span class="badge text-bg-warning text-dark rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-stars"></i> YOUR CARD GAME DESTINATION
                        </span>
                        <h1 class="display-4 fw-bolder mb-3">
                            THINK SMART.<br>
                            <span class="text-warning">PLAY STRATEGIC.</span>
                        </h1>
                        <p class="lead text-white-50 mb-4">
                            Dari game santai bersama keluarga hingga cabaran strategi bersama rakan.
                            Cari card game yang sesuai dengan gaya permainan anda!
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#produk" class="btn btn-warning btn-lg fw-bold">
                                <i class="bi bi-bag-fill"></i> Explore Games
                            </a>
                            <a href="#kategori" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-grid"></i> Browse Categories
                            </a>
                        </div>
                        <div class="d-flex flex-wrap gap-4 mt-4">
                            <div>
                                <h3 class="fw-bolder text-warning mb-0">20+</h3>
                                <small class="text-white-50">Card Games</small>
                            </div>
                            <div>
                                <h3 class="fw-bolder text-warning mb-0">7</h3>
                                <small class="text-white-50">Categories</small>
                            </div>
                            <div>
                                <h3 class="fw-bolder text-warning mb-0">1</h3>
                                <small class="text-white-50">Perfect Game Night</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <!-- HERO IMAGE -->
                <div class="ratio ratio-4x3 bg-light rounded-4 overflow-hidden">
                    <img src="images/13_TheMind.jpg"
                        class="w-100 h-100 object-fit"
                        alt="Bun Chick's Card Games">
                </div>
                </div>
            </div>
        </section>

        <!-- PROMOTION CAROUSEL -->
        <section class="mb-5">
            <div id="heroCarousel" class="carousel slide shadow rounded-4 overflow-hidden" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <?php foreach ($slides as $i => $s): ?>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
                <div class="carousel-inner">
                    <?php foreach ($slides as $i => $s): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>" data-bs-interval="4500">
                            <div class="bg-<?= $s['color'] ?> text-white">
                                <div class="row align-items-center g-0">
                                    <div class="col-md-7">
                                        <div class="p-4 p-md-5">
                                            <span class="badge bg-white text-dark mb-3">BUN CHICK'S CARD GAMES</span>
                                            <h2 class="display-6 fw-bolder"><?= $s['title'] ?></h2>
                                            <p class="lead mb-3"><?= $s['text'] ?></p>
                                            <a href="#produk" class="btn btn-light fw-bold">
                                                Shop Now <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <!-- IMAGE PLACEHOLDER: masukkan gambar promosi di sini -->
                                        <!-- PROMOTION IMAGE -->
                                        <div class="ratio ratio-16x9 bg-light overflow-hidden">
                                            <img src="<?= htmlspecialchars($s['img']) ?>"
                                                class="w-100 h-100 object-fit"
                                                alt="<?= htmlspecialchars($s['title']) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>

        <!-- STORE HIGHLIGHTS -->
        <section class="row g-3 mb-5">
            <div class="col-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-controller fs-1 text-primary"></i>
                        <div>
                            <h6 class="fw-bold mb-1">20 Games</h6><small class="text-secondary">Pilihan menarik</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-people fs-1 text-success"></i>
                        <div>
                            <h6 class="fw-bold mb-1">For Everyone</h6><small class="text-secondary">Main bersama-sama</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-lightbulb fs-1 text-warning"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Think & Win</h6><small class="text-secondary">Asah strategi</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-gift fs-1 text-danger"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Great Gift</h6><small class="text-secondary">Hadiah untuk semua</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CATEGORIES -->
        <section id="kategori" class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <span class="text-primary fw-bold text-uppercase small">Find your game</span>
                    <h2 class="fw-bolder mb-0">Shop by Category</h2>
                    <p class="text-secondary mb-0">Pilih jenis permainan mengikut minat anda.</p>
                </div>
                <a href="#produk" class="btn btn-outline-dark">View All Games <i class="bi bi-arrow-down"></i></a>
            </div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                <?php foreach ($categories as $cat): ?>
                    <div class="col">
                        <a href="#produk" class="text-decoration-none">
                            <div class="card h-100 border-0 shadow-sm text-center">
                                <div class="card-body py-4">
                                    <i class="bi <?= $cat['icon'] ?> display-5 text-<?= $cat['color'] ?>"></i>
                                    <h6 class="fw-bold text-dark mt-3 mb-1"><?= $cat['name'] ?></h6>
                                    <small class="text-secondary"><?= $cat['desc'] ?></small>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- PRODUCT COLLECTION -->
        <section id="produk" class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <span class="text-primary fw-bold text-uppercase small">The collection</span>
                    <h2 class="fw-bolder mb-0"><i class="bi bi-stars text-warning"></i> Explore Our Card Games</h2>
                    <p class="text-secondary mb-0">Cari permainan kegemaran anda daripada koleksi kami.</p>
                </div>
                <span class="badge text-bg-dark fs-6"><?= count($products) ?> Products</span>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-4 g-3">
                <?php foreach ($products as $p): ?>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="position-relative">

                                <!-- PRODUCT IMAGE -->
                                <div class="ratio ratio-4x3 bg-light overflow-hidden">

                                    <?php if (!empty($p['img'])): ?>
                                        <img src="<?= htmlspecialchars($p['img']) ?>"
                                            class="w-100 h-100 object-fit-contain"
                                            alt="<?= htmlspecialchars($p['name']) ?>">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center text-secondary">
                                            <div class="text-center">
                                                <i class="bi bi-image display-4"></i>
                                                <small class="d-block">Product Image</small>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                </div>

                                <span class="badge text-bg-<?= $p['color'] ?> position-absolute top-0 start-0 m-2">
                                    <?= $p['tag'] ?>
                                </span>

                                <span class="badge text-bg-light text-dark position-absolute top-0 end-0 m-2">
                                    <?= $p['id'] ?>
                                </span>

                            </div>
                            <div class="card-body d-flex flex-column">
                                <small class="text-primary fw-semibold"><?= $p['category'] ?></small>
                                <h5 class="card-title fw-bold mt-1"><?= $p['name'] ?></h5>
                                <p class="card-text text-secondary small"><?= $p['desc'] ?></p>
                                <div class="d-flex flex-wrap gap-2 mt-auto mb-3">
                                    <span class="badge bg-light text-dark border"><i class="bi bi-people"></i> <?= $p['players'] ?></span>
                                    <span class="badge bg-light text-dark border"><i class="bi bi-person"></i> <?= $p['age'] ?></span>
                                    <span class="badge bg-light text-dark border"><i class="bi bi-clock"></i> <?= $p['time'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                    <span class="fs-5 fw-bolder text-dark">RM<?= number_format($p['price'], 2) ?></span>
                                    <a href="#" class="btn btn-primary btn-sm fw-semibold">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- HELP CUSTOMER CHOOSE -->
        <section class="mb-5">
            <div class="text-center mb-4">
                <span class="text-primary fw-bold text-uppercase small">Not sure where to start?</span>
                <h2 class="fw-bolder">Find the Right Game for You</h2>
                <p class="text-secondary">Pilih berdasarkan pengalaman dan gaya permainan anda.</p>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-success text-white shadow-sm">
                        <div class="card-body p-4">
                            <i class="bi bi-emoji-smile display-4"></i>
                            <h4 class="fw-bold mt-3">Beginner</h4>
                            <p class="mb-0">Baru nak mula? Cuba UNO Classic, Snap atau Old Maid. Mudah dipelajari dan sesuai untuk sesi santai.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-warning text-dark shadow-sm">
                        <div class="card-body p-4">
                            <i class="bi bi-lightning-charge display-4"></i>
                            <h4 class="fw-bold mt-3">Intermediate</h4>
                            <p class="mb-0">Sedia untuk cabaran seterusnya? Cuba Monopoly Deal, Sushi Go Party! atau Skyjo.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-dark text-white shadow-sm">
                        <div class="card-body p-4">
                            <i class="bi bi-trophy display-4"></i>
                            <h4 class="fw-bold mt-3">Advanced</h4>
                            <p class="mb-0">Suka membaca strategi lawan? Terokai Skull, Love Letter atau SCOUT.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="mb-5">
            <div class="mb-3">
                <span class="text-primary fw-bold text-uppercase small">Need help?</span>
                <h2 class="fw-bolder mb-0"><i class="bi bi-question-circle text-primary"></i> Frequently Asked Questions</h2>
            </div>
            <div class="accordion shadow-sm" id="faq">
                <?php
                $faq = [
                    ['Bagaimana nak pilih card game yang sesuai?', 'Pilih berdasarkan jumlah pemain, umur yang disyorkan dan jenis permainan. Anda juga boleh rujuk kategori yang disediakan di atas.'],
                    ['Adakah semua game sesuai untuk beginner?', 'Tidak semestinya. Setiap game mempunyai tahap kesukaran berbeza. Semak penerangan produk sebelum membuat pilihan.'],
                    ['Bagaimana saya tahu jumlah pemain yang diperlukan?', 'Maklumat minimum dan maksimum pemain dipaparkan pada setiap product card.'],
                    ['Bolehkah saya membeli lebih daripada satu game?', 'Boleh. Pilih game yang anda mahu dan tambahkannya ke cart.'],
                ];
                foreach ($faq as $i => $f):
                ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i ? 'collapsed' : '' ?> fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                                <?= $f[0] ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faq">
                            <div class="accordion-body text-secondary"><?= $f[1] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- CALL TO ACTION -->
        <section class="bg-primary text-white text-center rounded-4 p-4 p-md-5 shadow mb-4">
            <i class="bi bi-suit-spade-fill display-4"></i>
            <h2 class="fw-bolder mt-3">Ready for Your Next Game Night?</h2>
            <p class="lead mb-4">Pilih card game kegemaran anda dan jadikan setiap pertemuan lebih menarik!</p>
            <a href="#produk" class="btn btn-warning btn-lg fw-bold">
                <i class="bi bi-bag-heart-fill"></i> Explore All Games
            </a>
        </section>

        <?= $content ?? '' ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>