@extends('layouts.app')

@section('content')
    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-blue-600">ELITE</span>
                </div>
                <div class="hidden md:ml-6 md:flex md:space-x-8 md:space-x-reverse">
                    <a href="#services" class="text-slate-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition">الخدمات</a>
                    <a href="#courses" class="text-slate-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition">الدورات</a>
                    <a href="#portfolio" class="text-slate-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition">أعمالي</a>
                    <a href="#contact" class="text-slate-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition">اتصل بي</a>
                </div>
                <div class="flex items-center gap-4">
                    <button id="langToggle" class="text-sm font-semibold text-slate-600 hover:text-blue-600">English</button>
                    <a href="#contact" class="bg-blue-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-blue-700 transition shadow-md">ابدأ الآن</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 hero-gradient overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:flex lg:items-center lg:gap-12">
                <div class="lg:w-1/2 text-right animate-fade-in">
                    <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
                        ارتقِ بمستقبلك المهني مع <span class="text-blue-600">Elite</span>
                    </h1>
                    <p class="text-lg lg:text-xl text-slate-600 mb-10 max-w-2xl ml-auto">
                        نقدم خدمات كتابة السيرة الذاتية، التحضير للمقابلات، ودورات تدريبية متخصصة لمساعدتك في الحصول على وظيفة أحلامك.
                    </p>
                    <div class="flex flex-wrap gap-4 justify-start">
                        <a href="#services" class="bg-blue-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg hover:shadow-blue-200">اكتشف الخدمات</a>
                        <a href="#courses" class="bg-white text-blue-600 border-2 border-blue-600 px-8 py-4 rounded-xl font-bold hover:bg-blue-50 transition">تصفح الدورات</a>
                    </div>
                    <div class="mt-10 flex items-center gap-6 justify-start">
                        <div class="flex -space-x-2 space-x-reverse">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?u=1" alt="">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?u=2" alt="">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?u=3" alt="">
                        </div>
                        <p class="text-sm text-slate-500 font-medium">+500 عميل راضٍ عن خدماتنا</p>
                    </div>
                </div>
                <div class="hidden lg:block lg:w-1/2 animate-fade-in stagger-2">
                    <div class="relative">
                        <div class="absolute -top-10 -left-10 w-64 h-64 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                        <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&auto=format" alt="Elite Future" class="w-full h-auto rounded-3xl shadow-2xl relative z-10">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4">خدماتي الاحترافية</h2>
                <div class="h-1.5 w-20 bg-blue-600 mx-auto rounded-full"></div>
                <p class="mt-6 text-slate-600 max-w-2xl mx-auto">اختر الخدمة التي تناسب احتياجاتك الحالية لنساعدك في الوصول إلى أهدافك.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="card-hover p-8 bg-slate-50 rounded-3xl border border-slate-100">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mb-6">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">كتابة السيرة الذاتية (CV)</h3>
                    <p class="text-slate-600 mb-6 font-light leading-relaxed">تصميم وكتابة سيرة ذاتية احترافية تتوافق مع أنظمة ATS لتضمن وصولك للمقابلة.</p>
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-blue-600 font-bold text-lg">$49</span>
                        <span class="text-sm text-slate-400">تسليم خلال 3 أيام</span>
                    </div>
                    <a href="#" class="block text-center border-2 border-blue-600 text-blue-600 py-3 rounded-xl font-bold hover:bg-blue-600 hover:text-white transition">طلب الخدمة الآن</a>
                </div>

                <!-- Service 2 -->
                <div class="card-hover p-8 bg-slate-50 rounded-3xl border border-slate-100">
                    <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600 text-2xl mb-6">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">التحضير للمقابلات</h3>
                    <p class="text-slate-600 mb-6 font-light leading-relaxed">جلسات محاكاة للمقابلات الشخصية مع نصائح ذهبية لتجاوز أي سؤال صعب بثقة.</p>
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-blue-600 font-bold text-lg">$75</span>
                        <span class="text-sm text-slate-400">جلسة لمدة 60 دقيقة</span>
                    </div>
                    <a href="#" class="block text-center border-2 border-blue-600 text-blue-600 py-3 rounded-xl font-bold hover:bg-blue-600 hover:text-white transition">احجز جلستك</a>
                </div>

                <!-- Service 3 -->
                <div class="card-hover p-8 bg-blue-600 rounded-3xl border border-blue-600 text-white">
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-white">باقة المساعدة الوظيفية</h3>
                    <p class="text-blue-100 mb-6 font-light leading-relaxed">باقة شاملة تضم الـ CV، التحضير، والتقديم على 10 وظائف مناسبة لك يدوياً.</p>
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-white font-bold text-lg">$199</span>
                        <span class="text-sm text-blue-200">خطة أسبوعين كاملين</span>
                    </div>
                    <a href="#" class="block text-center bg-white text-blue-600 py-3 rounded-xl font-bold hover:bg-blue-50 transition shadow-lg">التواصل للاستفسار</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Assistance / CV Upload Section -->
    <section class="py-20 bg-slate-900 text-white overflow-hidden relative">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-blue-600/10 skew-x-12 transform translate-x-20"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:flex lg:items-center lg:gap-20">
                <div class="lg:w-1/2 mb-12 lg:mb-0">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-6 italic">خدمة المراجعة المجانية!</h2>
                    <p class="text-slate-400 text-lg mb-8 leading-relaxed">
                        ارفع سيرتك الذاتية الحالية وسأقوم بمراجعتها وتقديم 3 نصائح لتحسينها مجانًا. هذه هي الخطوة الأولى لتميزك.
                    </p>
                    <ul class="space-y-4 mb-10 text-slate-300">
                        <li class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-blue-500"></i> مراجعة دقيقة من قبل خبراء
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-blue-500"></i> ملاحظات على التنسيق والمحتوى
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-blue-500"></i> رد خلال 48 ساعة
                        </li>
                    </ul>
                </div>
                <div class="lg:w-1/2">
                    <div class="glass p-8 rounded-3xl border-slate-700">
                        @if(session('success'))
                            <div class="bg-green-500/20 border border-green-500 text-green-200 p-4 rounded-xl mb-6 text-center">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('inquiry.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium mb-2 text-slate-300">الاسم الكامل</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 transition outline-none" placeholder="اكتب اسمك هنا">
                                @error('name') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2 text-slate-300">البريد الإلكتروني</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 transition outline-none" placeholder="example@mail.com">
                                @error('email') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div id="uploadContainer" class="border-2 border-dashed border-slate-700 rounded-2xl p-8 text-center hover:border-blue-500 transition cursor-pointer relative">
                                <i class="fas fa-cloud-upload-alt text-4xl text-slate-500 mb-4"></i>
                                <p class="text-slate-400" id="fileName">قم بسحب وإفلات الـ CV هنا أو اضغط للاختيار</p>
                                <input type="file" name="cv" id="cvInput" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <span class="text-xs text-slate-500 mt-2 block">يدعم PDF, DOCX (بحد أقصى 5MB)</span>
                            </div>
                            @error('cv') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            
                            <button type="submit" class="w-full bg-blue-600 py-4 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-900/20">إرسال للمراجعة</button>
                        </form>
                    </div>

                    @push('scripts')
                    <script>
                        document.getElementById('cvInput').addEventListener('change', function(e) {
                            const fileName = e.target.files[0] ? e.target.files[0].name : 'قم بسحب وإفلات الـ CV هنا أو اضغط للاختيار';
                            document.getElementById('fileName').innerText = fileName;
                            document.getElementById('uploadContainer').classList.add('border-blue-500');
                        });
                    </script>
                    @endpush
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-right">
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4">دوراتي التدريبية</h2>
                    <p class="text-slate-600">تعلم المهارات التي يطلبها سوق العمل اليوم في جلسات تفاعلية عبر Zoom.</p>
                </div>
                <a href="#" class="text-blue-600 font-bold hover:underline mb-2">عرض كل الدورات <i class="fas fa-arrow-left mr-2"></i></a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Course 1 -->
                <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-100">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format" alt="Course" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold">بث مباشر</div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold mb-3">احتراف المقابلات الوظيفية بالإنجليزية</h3>
                        <p class="text-slate-500 text-sm mb-6 line-clamp-2">تعلم كيف تعبر عن مهاراتك بطلاقة وتجيب على الأسئلة الشائكة في المقابلات الدولية.</p>
                        <div class="flex items-center gap-4 mb-6">
                            <i class="fas fa-video text-blue-600"></i>
                            <span class="text-xs text-slate-500">نظام المحاضرات: Zoom Live</span>
                        </div>
                        <div class="flex items-center justify-between border-t pt-6">
                            <div>
                                <span class="text-slate-400 line-through text-sm">$120</span>
                                <span class="text-blue-600 font-bold text-xl block">$79</span>
                            </div>
                            <button class="bg-slate-900 text-white px-6 py-2 rounded-xl font-bold hover:bg-blue-600 transition">سجل الآن</button>
                        </div>
                    </div>
                </div>

                <!-- Course 2 -->
                <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-100">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=600&auto=format" alt="Course" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-bold">الأكثر مبيعاً</div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold mb-3">صناعة البراند الشخصي على LinkedIn</h3>
                        <p class="text-slate-500 text-sm mb-6 line-clamp-2">كيف تجذب مسؤولي التوظيف إليك دون أن تبحث عنهم، وتجعل بروفايلك مغناطيساً للفرص.</p>
                        <div class="flex items-center gap-4 mb-6">
                            <i class="fas fa-video text-blue-600"></i>
                            <span class="text-xs text-slate-500">نظام المحاضرات: Zoom Live</span>
                        </div>
                        <div class="flex items-center justify-between border-t pt-6">
                            <div>
                                <span class="text-slate-400 line-through text-sm">$90</span>
                                <span class="text-blue-600 font-bold text-xl block">$45</span>
                            </div>
                            <button class="bg-slate-900 text-white px-6 py-2 rounded-xl font-bold hover:bg-blue-600 transition">سجل الآن</button>
                        </div>
                    </div>
                </div>

                <!-- Course 3 -->
                <div class="card-hover bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-100">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1454165833767-027ffea9e77b?w=600&auto=format" alt="Course" class="w-full h-56 object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold mb-3">مهارات الـ Microsoft Office للوظائف</h3>
                        <p class="text-slate-500 text-sm mb-6 line-clamp-2">دورة عملية تركز على المهارات التي تحتاجها فعلياً في العمل اليومي لاجتياز الاختبارات التقنية.</p>
                        <div class="flex items-center gap-4 mb-6">
                            <i class="fas fa-video text-blue-600"></i>
                            <span class="text-xs text-slate-500">نظام المحاضرات: Zoom Live</span>
                        </div>
                        <div class="flex items-center justify-between border-t pt-6">
                            <div>
                                <span class="text-slate-400 line-through text-sm">$60</span>
                                <span class="text-blue-600 font-bold text-xl block">$29</span>
                            </div>
                            <button class="bg-slate-900 text-white px-6 py-2 rounded-xl font-bold hover:bg-blue-600 transition">سجل الآن</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
