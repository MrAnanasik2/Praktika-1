<main class="container mt-5 pt-5">

    <!-- Главный блок -->
    <section class="light-block hero-section">
        <div class="row align-items-center">

            <div class="col-md-6">
                <h1 class="display-4 font-weight-bold">
                    Велопрогулки ближе к природе
                </h1>

                <p class="lead">
                    Арендуйте электровелосипед и отправляйтесь
                    исследовать красивые лесные и парковые тропы.
                </p>

                <a href="#" class="btn btn-lg mt-3">
                    Выбрать велосипед
                </a>
            </div>

            <div class="col-md-6 mt-4 mt-md-0">
                <img src="<?= Yii::getAlias('@web')?>/images/velik.jpg"
                     class="img-fluid rounded"
                     alt="Электровелосипед">
            </div>

        </div>
    </section>

    <!-- Преимущества -->
    <section class="text-center my-5">

        <h2>Почему выбирают нас?</h2>

        <p>Всё необходимое для комфортной прогулки</p>

        <div class="row mt-4">

            <div class="col-md-4 mb-3">
                <div class="light-block h-100">
                    <h4>Экологично</h4>
                    <p>
                        Наслаждайтесь природой и заботьтесь
                        об окружающей среде.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="light-block h-100">
                    <h4>Комфортно</h4>
                    <p>
                        Электродвигатель помогает преодолевать
                        большие расстояния.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="light-block h-100">
                    <h4>Красивые маршруты</h4>
                    <p>
                        Исследуйте леса, парки и природные
                        достопримечательности.
                    </p>
                </div>
            </div>

        </div>

    </section>


<!-- Выбор велосипедов -->
<section class="bikes-section my-5">

<div class="text-center mb-4">
    <h2>Выберите свой велосипед</h2>
    <p>Подберите велосипед для своей прогулки</p>
</div>

<div class="row">

    <!-- Городской велосипед -->
    <div class="col-md-4 mb-4">
        <div class="bike-card h-100">
            <img src="<?= Yii::getAlias('@web')?>/images/gorod.jpg"        
            alt="Городской велосипед">

            <div class="bike-info">
                <h4>Городской</h4>

                <p>
                    Удобный электровелосипед для прогулок по городу,
                    паркам и ровным дорожкам.
                </p>

                <h5>500 ₽ / час</h5>

                <a href="#" class="btn btn-block mt-3">
                    Арендовать
                </a>
            </div>
        </div>
    </div>

    <!-- Внедорожный велосипед -->
    <div class="col-md-4 mb-4">
        <div class="bike-card h-100">
            <img src="<?= Yii::getAlias('@web')?>/images/vnegorod.jpg"
                 alt="Внедорожный велосипед">

            <div class="bike-info">
                <h4>Внедорожный</h4>

                <p>
                    Подходит для лесных троп, грунтовых дорог
                    и путешествий по пересечённой местности.
                </p>

                <h5>700 ₽ / час</h5>

                <a href="#" class="btn btn-block mt-3">
                    Арендовать
                </a>
            </div>
        </div>
    </div>

    <!-- Спортивный велосипед -->
    <div class="col-md-4 mb-4">
        <div class="bike-card h-100">
            <img src="<?= Yii::getAlias('@web')?>/images/sports.jpg"
                 alt="Спортивный велосипед">

            <div class="bike-info">
                <h4>Спортивный</h4>

                <p>
                    Лёгкий и быстрый электровелосипед для активных
                    прогулок и длинных маршрутов.
                </p>

                <h5>800 ₽ / час</h5>

                <a href="#" class="btn btn-block mt-3">
                    Арендовать
                </a>
            </div>
        </div>
    </div>

</div>

</section>


    <!-- Природные маршруты -->
    <section class="text-center my-5">

        <h2>Откройте новые маршруты</h2>

        <p>
            Отправляйтесь навстречу новым впечатлениям
        </p>

        <img src="https://images.unsplash.com/photo-1471506480208-91b3a4cc78be?w=1200"
             class="img-fluid rounded route-image"
             alt="Велосипедная прогулка">

    </section>

</main>