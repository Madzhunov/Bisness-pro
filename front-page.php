<?php get_header(); ?>

<section id="home" class="hero-slider mt-16">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920');">
                <div class="slide-overlay"></div>
                <div class="container mx-auto px-4 relative z-10">
                    <div class="max-w-2xl text-white animate-fadeInUp">
                        <h1 class="text-4xl md:text-6xl font-bold mb-4">Професионални Бизнес Решения</h1>
                        <p class="text-lg md:text-xl mb-8">Изграждаме успешни партньорства и развиваме вашия бизнес</p>
                        <button class="bg-blue-600 text-white px-8 py-3 rounded-full text-lg hover:bg-blue-700 transition">Научете повече</button>
                    </div>
                </div>
            </div>
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1920');">
                <div class="slide-overlay"></div>
                <div class="container mx-auto px-4 relative z-10">
                    <div class="max-w-2xl text-white">
                        <h1 class="text-4xl md:text-6xl font-bold mb-4">Иновативни Подходи</h1>
                        <p class="text-lg md:text-xl mb-8">Модерни технологии и експертни решения</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Добре дошли в БизнесПро</h2>
        <p class="text-lg text-gray-600">Вашият текст тук...</p>
    </div>
</section>

<section id="portfolio" class="py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12">Нашето Портфолио</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="portfolio-item relative rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800" alt="Project 1" class="w-full h-64 object-cover">
                <div class="portfolio-overlay text-white text-center p-4">
                    <h3 class="text-xl font-bold mb-2">Финансова Платформа</h3>
                </div>
            </div>
            </div>
    </div>
</section>

<section id="gallery" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12">Галерия</h2>
        <div class="flex justify-center mb-8">
            <div class="flex flex-wrap gap-4">
                <button class="filter-btn active px-6 py-2 rounded-full bg-blue-600 text-white" data-filter="all">Всички</button>
                <button class="filter-btn px-6 py-2 rounded-full bg-gray-200 hover:bg-gray-300 transition" data-filter="office">Офис</button>
                <button class="filter-btn px-6 py-2 rounded-full bg-gray-200 hover:bg-gray-300 transition" data-filter="team">Екип</button>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4" id="galleryGrid">
            <div class="gallery-item" data-category="office">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=400" class="w-full h-64 object-cover rounded-lg">
            </div>
             <div class="gallery-item" data-category="team">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=400" class="w-full h-64 object-cover rounded-lg">
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>