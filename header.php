<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?> </head>
<body <?php body_class(); ?>>
    
    <header class="header-sticky">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="<?php echo home_url(); ?>" class="flex items-center text-decoration-none">
                        <i class="fas fa-building text-3xl text-blue-600 mr-3"></i>
                        <span class="text-xl font-bold text-gray-800">БизнесПро</span>
                    </a>
                </div>
                
                <ul class="desktop-menu hidden md:flex space-x-8 list-none">
                    <li><a href="#home" class="hover:text-blue-600 transition text-gray-800">Начало</a></li>
                    <li><a href="#about" class="hover:text-blue-600 transition text-gray-800">За нас</a></li>
                    <li><a href="#services" class="hover:text-blue-600 transition text-gray-800">Услуги</a></li>
                    <li><a href="#portfolio" class="hover:text-blue-600 transition text-gray-800">Портфолио</a></li>
                    <li><a href="#gallery" class="hover:text-blue-600 transition text-gray-800">Галерия</a></li>
                    <li><a href="#contact" class="hover:text-blue-600 transition text-gray-800">Контакти</a></li>
                </ul>
                
                <button class="hidden md:block bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition">
                    <i class="fas fa-phone mr-2"></i> Свържете се
                </button>
                
                <button class="md:hidden text-2xl" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </nav>
    </header>
    
    <div class="mobile-menu" id="mobileMenu">
        <div class="p-6">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-xl font-bold">Меню</h3>
                <button id="closeMobileMenu" class="text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <ul class="space-y-4">
                <li><a href="#home" class="block py-2 text-lg">Начало</a></li>
                <li><a href="#about" class="block py-2 text-lg">За нас</a></li>
                <li><a href="#services" class="block py-2 text-lg">Услуги</a></li>
                <li><a href="#portfolio" class="block py-2 text-lg">Портфолио</a></li>
                <li><a href="#gallery" class="block py-2 text-lg">Галерия</a></li>
                <li><a href="#contact" class="block py-2 text-lg">Контакти</a></li>
            </ul>
        </div>
    </div>