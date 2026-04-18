<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Elite Platform') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Scripts & Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900">
    @yield('content')

    <!-- Footer -->
    <footer id="contact" class="bg-slate-50 pt-20 pb-10 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-right">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="md:col-span-2">
                    <span class="text-3xl font-bold text-blue-600 block mb-6">ELITE</span>
                    <p class="text-slate-500 max-w-sm ml-auto leading-relaxed">
                        منصة احترافية تهدف إلى تمكين الشباب العربي في مسيرتهم المهنية من خلال خدمات مخصصة ودورات تدريبية عالية الجودة.
                    </p>
                    <div class="flex gap-4 mt-8 justify-start flex-row-reverse">
                        <a href="#" class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold mb-6">روابط سريعة</h4>
                    <ul class="space-y-4 text-slate-500 text-sm">
                        <li><a href="#services" class="hover:text-blue-600 transition">الخدمات</a></li>
                        <li><a href="#courses" class="hover:text-blue-600 transition">الدورات</a></li>
                        <li><a href="#portfolio" class="hover:text-blue-600 transition">أعمالي</a></li>
                        <li><a href="#" class="hover:text-blue-600 transition">المدونة</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-6">تواصل معي</h4>
                    <ul class="space-y-4 text-slate-500 text-sm">
                        <li class="flex items-center gap-3 justify-end">contact@elite.com <i class="fas fa-envelope text-blue-600"></i></li>
                        <li class="flex items-center gap-3 justify-end">+966 50 000 0000 <i class="fas fa-phone text-blue-600"></i></li>
                        <li class="flex items-center gap-3 justify-end">الرياض، المملكة العربية السعودية <i class="fas fa-map-marker-alt text-blue-600"></i></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-200 pt-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-sm text-slate-400">© {{ date('Y') }} Elite Platform. جميع الحقوق محفوظة.</p>
                <div class="flex hex-xs text-slate-400 gap-6">
                    <a href="#" class="hover:text-blue-600 transition">سياسة الخصوصية</a>
                    <a href="#" class="hover:text-blue-600 transition">الشروط والأحكام</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/YOUR_NUMBER" class="floating-whatsapp bg-green-500 text-white w-16 h-16 rounded-full flex items-center justify-center text-3xl shadow-2xl animate-bounce">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        // Smooth Scrolling for links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
