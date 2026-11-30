<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLAYBACK</title>
    <link rel="stylesheet" href="{{ asset('css/playback.css') }}">
</head>
<body>
    <header>
        <h1>PLAYBACK</h1>
    </header>

    <main>
        <!-- バナー -->
     <section class="hero-banner">
         <div class="banner-slides">

        <!-- ① PLAYBACKロゴ -->
        <div class="banner-slide active">
            <img src="{{ asset('images/playback-banner.png') }}" alt="PLAYBACK">
        </div>

        <!-- ② 私のおすすめ -->
        <div class="banner-slide">
            <img src="{{ asset('images/my-banner.png') }}" alt="私のおすすめ">
        </div>

        <!-- ③ ランダムおすすめ -->
        <div class="banner-slide">
            <img src="{{ asset('images/random-banner.png') }}" alt="ランダムおすすめ">
        </div>

        </div>

    <!-- 左右の切り替えボタン -->
    <button class="banner-prev" type="button">
        ‹
    </button>

    <button class="banner-next" type="button">
        ›
    </button>

      </section>

      <script>
    // スライド
    const slides = document.querySelectorAll('.banner-slide');

    // 左右のボタン
    const prevButton = document.querySelector('.banner-prev');
    const nextButton = document.querySelector('.banner-next');

    // 現在表示しているスライド番号
    let currentIndex = 0;

    // タイマー管理用
    let autoPlayTimer;
    let resumeTimer;

    // 時間設定（ミリ秒）
    const AUTO_PLAY_INTERVAL = 5000;
    const RESUME_DELAY = 8000;

    // スライドを切り替える
    function showSlide(index) {
        slides.forEach(slide => {
            slide.classList.remove('active');
        });

        currentIndex = (index + slides.length) % slides.length;

        slides[currentIndex].classList.add('active');
    }

    // 次のスライドへ
    function nextSlide() {
        showSlide(currentIndex + 1);
    }

    // 前のスライドへ
    function prevSlide() {
        showSlide(currentIndex - 1);
    }

    // 自動切り替えを開始
    function startAutoPlay() {
        clearInterval(autoPlayTimer);

        autoPlayTimer = setInterval(() => {
            nextSlide();
        }, AUTO_PLAY_INTERVAL);
    }

    // 手動操作後の処理
    function handleManualControl(direction) {
        clearInterval(autoPlayTimer);
        clearTimeout(resumeTimer);

        if (direction === 'next') {
            nextSlide();
        } else {
            prevSlide();
        }

        // 8秒後に自動切り替えを再開
        resumeTimer = setTimeout(() => {
            startAutoPlay();
        }, RESUME_DELAY);
    }

    // ボタン操作
    prevButton.addEventListener('click', () => {
        handleManualControl('prev');
    });

    nextButton.addEventListener('click', () => {
        handleManualControl('next');
    });

    // 最初のスライドを表示して自動切り替え開始
    showSlide(0);
    startAutoPlay();
</script>

<!-- ③ 検索エリア -->
<div class="search-area">

    <form class="search-form" id="game-search-form">

        <!-- 虫眼鏡アイコン -->
        <span class="search-icon">⌕</span>

        <!-- 検索入力欄 -->
        <input
            type="search"
            id="game-search-input"
            placeholder="ゲーム名で検索"
            autocomplete="off"
        >

        <!-- 検索ボタン -->
        <button type="submit" class="search-button">
            検索
        </button>

    </form>

    <!-- 現在の検索条件 -->
    <div class="search-conditions" id="search-conditions">
        <!-- 選択中の条件をここに表示する -->
    </div>

</div>
<script>
    const searchForm = document.querySelector('#game-search-form');
    const searchInput = document.querySelector('#game-search-input');

    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const keyword = searchInput.value.trim();

        if (keyword === '') {
            return;
        }

        console.log('検索キーワード:', keyword);
    });
</script>

<!-- ② ジャンル一覧 -->
<div class="content-layout">
    
 <section class="genre-area">
    
    <!-- ランダムおすすめボタン -->
    <button type="button" class="random-button">
        迷っている人へ！
    </button>
    <!-- ジャンル一覧 -->
    <div class="genre-list">

        <button type="button" class="genre-button">
            アクション
        </button>

        <button type="button" class="genre-button">
            シミュレーション
        </button>

        <button type="button" class="genre-button">
            ほのぼの
        </button>

        <button type="button" class="genre-button">
            レース
        </button>

    </div>

 </section>

<!-- ④ プラットフォーム別ゲーム一覧 -->
<section class="game-area">

    <!-- Nintendo Switch -->
    <section class="platform-section">

        <h2 class="platform-title">Nintendo Switch・Nintendo Switch2</h2>

        <div class="game-list">

        <!-- ゼルダの伝説 ブレス オブ ザ ワイルド -->
            <div class="game-card game-card--switch">
                <div class="game-image">
                <img src="{{ asset('images/zelda-wild.png') }}" alt="ゼルダの伝説 ブレス オブ ザ ワイルド">
                </div>
                <p class="game-title">
                    ゼルダの伝説 ブレス オブ ザ ワイルド
                </p>
            </div>

            <!-- マリオカート ワールド -->
            <div class="game-card game-card--switch">
                <div class="game-image">
                <img src="{{ asset('images/mario-kart-world.png') }}" alt="マリオカート ワールド">
                </div>
                <p class="game-title">
                    マリオカート ワールド
                </p>
            </div>

            <div class="game-card game-card--switch">
                <div class="game-image">画像③</div>
            </div>

            <div class="game-card game-card--switch">
                <div class="game-image">画像④</div>
            </div>

            <div class="game-card game-card--switch">
                <div class="game-image">画像⑤</div>
            </div>

        </div>

        <!-- もっと見るボタン -->
        <button type="button" class="more-button">
           もっと見る <span>›</span>
        </button>

    </section>

    <!-- Nintendo 3DS -->
    <section class="platform-section">

        <h2 class="platform-title">Nintendo 3DS</h2>

        <div class="game-list">

        <!-- とびだせ どうぶつの森 -->
            <div class="game-card game-card--ds">
                <div class="game-image">
                <img src="{{ asset('images/ACNL.png') }}" alt="とびだせ どうぶつの森">
                </div>
                <p class="game-title">
                    とびだせ どうぶつの森
                </p>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像②</div>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像③</div>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像④</div>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像⑤</div>
            </div>

        </div>

        <!-- もっと見るボタン -->
        <button type="button" class="more-button">
           もっと見る <span>›</span>
        </button>

    </section>

    <!-- Nintendo DS -->
    <section class="platform-section">

        <h2 class="platform-title">Nintendo DS</h2>

        <div class="game-list">

        <!-- おかえり！ちびロボ！ハッピーリッチー大そうじ！ -->
            <div class="game-card game-card--ds">
                <div class="game-image">
                <img src="{{ asset('images/chibi-robo-clean-sweep.png') }}" alt="おかえり！ちびロボ！ハッピーリッチー大そうじ！">
                </div>
                <p class="game-title">
                    おかえり！ちびロボ！ハッピーリッチー大そうじ！
                </p>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像②</div>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像③</div>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像④</div>
            </div>

            <div class="game-card game-card--ds">
                <div class="game-image">画像⑤</div>
            </div>

        </div>

        <!-- もっと見るボタン -->
        <button type="button" class="more-button">
           もっと見る <span>›</span>
        </button>

    </section>

</div>

    </main>
    </body>
</html>
