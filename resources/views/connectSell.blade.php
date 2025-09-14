<x-app-layout>
    <x-slot name="header">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <i class="fas fa-book-medical ml-2"></i>
                  بيع كتب جديدة كونيكت
            </h2>
        </div>
    </x-slot>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
        body {
            font-family: 'Tajawal', sans-serif;
        }
        .select-custom {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23374151'%3E%3Cpath d='M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 0.5rem center;
            background-size: 16px 12px;
            padding-left: 2.5rem;
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <body class="bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            <!-- Main Content -->
            <main class="py-8">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">

                            <!-- Success Message -->
                            @if (session('message'))
                                <div class="bg-green-100 dark:bg-green-900 border-l-4 border-green-500 text-green-700 dark:text-green-100 p-4 mb-6 rounded-md shadow-sm" role="alert">
                                    <div class="flex items-center">
                                        <div class="py-1">
                                            <svg class="h-6 w-6 text-green-500 dark:text-green-300 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold">تم بنجاح!</p>
                                            <p>{{ session('message') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Form -->
                            <form class="space-y-6" method="POST" action="{{ route('sellConnect') }}">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                    <!-- السنة الدراسية -->
                                    <div class="flex flex-col">
                                        <label class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            <i class="fas fa-graduation-cap ml-2"></i>
                                            العام الدراسي
                                        </label>
                                        <div class="relative">
                                            <select name="year" id="yearSelect"
                                                class="w-full px-4 py-2.5 text-gray-700 bg-white dark:bg-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 select-custom appearance-none">
                                                <option value="">اختر العام الدراسي</option>
                                                <option value="1">الصف الأول</option>
                                                <option value="2">الصف الثاني</option>
                                                <option value="3">الصف الثالث</option>
                                                <option value="4">الصف الرابع</option>
                                                <option value="5">الصف الخامس</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- الترم -->
                                    <div class="flex flex-col">
                                        <label class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            <i class="fas fa-calendar-alt ml-2"></i>
                                            الترم
                                        </label>
                                        <div class="relative">
                                            <select name="sem" id="semesterSelect"
                                                class="w-full px-4 py-2.5 text-gray-700 bg-white dark:bg-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 select-custom appearance-none">
                                                <option value="">اختر الترم</option>
                                                <option value="1">الترم الأول</option>
                                                <option value="2">الترم الثاني</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- اسم الكتاب -->
                                    <div class="flex flex-col">
                                        <label class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            <i class="fas fa-book ml-2"></i>
                                            اسم الكتاب
                                        </label>
                                        <div class="relative">
                                            <select name="name" id="bookSelect"
                                                class="w-full px-4 py-2.5 text-gray-700 bg-white dark:bg-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 select-custom appearance-none">
                                                <option value="">اختر السنة والترم أولاً</option>
                                            </select>
                                            <span id="bookLoading" class="hidden absolute left-3 top-3">
                                                <div class="loader"></div>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- الكمية -->
                                    <div class="flex flex-col">
                                        <label class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            <i class="fas fa-cubes ml-2"></i>
                                            الكمية
                                        </label>
                                        <div class="relative">
                                            <input type="number" name="quantity" required placeholder="أدخل الكمية"
                                                class="w-full px-4 py-2.5 text-center text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 input-focus" />
                                            <div class="absolute inset-y-0 left-2 flex items-center pl-3 pointer-events-none">
                                                <i class="fas fa-hashtag text-gray-400"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- السعر -->
                                    <div class="flex flex-col">
                                        <label class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            <i class="fas fa-tag ml-2"></i>
                                            السعر
                                        </label>
                                        <div class="relative">
                                            <input type="number" name="price" required placeholder="أدخل السعر"
                                                class="w-full px-4 py-2.5 text-center text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 input-focus" />
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="fas fa-pound-sign text-gray-400"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="flex justify-center mt-8">
                                    <button type="submit"
                                        class="flex items-center justify-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow-md transition duration-300 ease-in-out transform hover:-translate-y-1">
                                        <i class="fas fa-plus-circle ml-2"></i>
                                        إضافة الكتاب
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const yearSelect = document.getElementById('yearSelect');
                const semesterSelect = document.getElementById('semesterSelect');
                const bookSelect = document.getElementById('bookSelect');
                const bookLoading = document.getElementById('bookLoading');
                
                // دالة لجلب الكتب بناءً على السنة والترم
                function fetchBooks() {
                    const year = yearSelect.value;
                    const semester = semesterSelect.value;
                    
                    if (year && semester) {
                        // إظهار مؤشر التحميل
                        bookLoading.classList.remove('hidden');
                        bookSelect.disabled = true;
                        
                        // إرسال طلب AJAX إلى الخادم
                        fetch(`/fetch-connect-books?year=${year}&sem=${semester}`)
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                // مسح الخيارات الحالية
                                bookSelect.innerHTML = '';
                                
                                if (data.success && data.books && data.books.length > 0) {
                                    // إضافة الخيار الافتراضي
                                    const defaultOption = document.createElement('option');
                                    defaultOption.value = '';
                                    defaultOption.textContent = 'اختر الكتاب';
                                    bookSelect.appendChild(defaultOption);
                                    
                                    // إضافة الكتب إلى القائمة
                                    data.books.forEach(book => {
                                        const option = document.createElement('option');
                                        option.value = book.id;
                                        option.textContent = book.name;
                                        bookSelect.appendChild(option);
                                    });
                                } else {
                                    const noOption = document.createElement('option');
                                    noOption.value = '';
                                    noOption.textContent = 'لا توجد كتب لهذا العام والترم';
                                    bookSelect.appendChild(noOption);
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                const errorOption = document.createElement('option');
                                errorOption.value = '';
                                errorOption.textContent = 'حدث خطأ في جلب البيانات';
                                bookSelect.innerHTML = '';
                                bookSelect.appendChild(errorOption);
                            })
                            .finally(() => {
                                bookLoading.classList.add('hidden');
                                bookSelect.disabled = false;
                            });
                    } else {
                        // إذا لم يتم اختيار السنة أو الترم
                        bookSelect.innerHTML = '';
                        const defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.textContent = 'اختر السنة والترم أولاً';
                        bookSelect.appendChild(defaultOption);
                    }
                }
                
                // إضافة مستمعي الأحداث للقوائم المنسدلة
                yearSelect.addEventListener('change', fetchBooks);
                semesterSelect.addEventListener('change', fetchBooks);
            });
        </script>
    </body>
</x-app-layout>