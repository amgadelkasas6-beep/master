<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الكتب</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .loader {
            border-top-color: #3498db;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .select-custom {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23374151'%3E%3Cpath d='M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 0.5rem center;
            background-size: 16px 12px;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold text-indigo-800 mb-4">
                <i class="fas fa-book-open mr-3"></i>
                نظام إدارة الكتب الدراسية
            </h1>
            <p class="text-xl text-gray-600">اختر الكتاب لمعرفة الكميات المتاحة وإضافة كميات جديدة</p>
        </header>

        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl p-6">
            <h2 class="text-2xl font-bold text-indigo-700 mb-6 text-center">
                <i class="fas fa-book-medical mr-2"></i>
                إضافة كتب جديدة
            </h2>
            
            <!-- Success Message -->
            <div id="successMessage" class="hidden bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span id="messageText"></span>
                </div>
            </div>
            
            <form id="bookForm" method="POST" action="<?php echo e(route('dextarAdds')); ?>" class="space-y-6">
                <?php echo csrf_field(); ?>
                
                <!-- السنة الدراسية -->
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-2">
                        <i class="fas fa-graduation-cap ml-2"></i>
                        العام الدراسي
                    </label>
                    <select name="year" id="yearSelect" class="w-full px-4 py-3 text-gray-700 bg-gray-50 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 select-custom appearance-none">
                        <option value="">اختر العام الدراسي</option>
                        <option value="1">الصف الأول</option>
                        <option value="2">الصف الثاني</option>
                        <option value="3">الصف الثالث</option>
                        <option value="4">الصف الرابع</option>
                    </select>
                </div>

                <!-- الترم -->
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt ml-2"></i>
                        الترم
                    </label>
                    <select name="sem" id="semesterSelect" class="w-full px-4 py-3 text-gray-700 bg-gray-50 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 select-custom appearance-none">
                        <option value="">اختر الترم</option>
                        <option value="1">الترم الأول</option>
                        <option value="2">الترم الثاني</option>
                    </select>
                </div>

                <!-- اسم الكتاب -->
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-2">
                        <i class="fas fa-book ml-2"></i>
                        اسم الكتاب
                    </label>
                    <select name="name" id="bookSelect" class="w-full px-4 py-3 text-gray-700 bg-gray-50 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 select-custom appearance-none">
                        <option value="">اختر اسم الكتاب</option>
                        <option value="connect1">Connect 1</option>
                        <option value="connect2">Connect 2</option>
                        <option value="connect3">Connect 3</option>
                        <option value="connect4">Connect 4</option>
                    </select>
                </div>

                <!-- Loading Indicator -->
                <div id="loading" class="hidden flex justify-center py-4">
                    <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12"></div>
                </div>

                <!-- Results -->
                <div id="results" class="hidden bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">البيانات المسترجعة:</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600">الكمية الإجمالية:</p>
                            <p id="totalQuantity" class="text-xl font-bold text-blue-700">0</p>
                        </div>
                        <div>
                            <p class="text-gray-600">الكمية الحالية:</p>
                            <p id="currentQuantity" class="text-xl font-bold text-blue-700">0</p>
                        </div>
                    </div>
                </div>

                <!-- الكمية -->
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-2">
                        <i class="fas fa-cubes ml-2"></i>
                        الكمية المضافة
                    </label>
                    <input type="number" name="quantity" required placeholder="أدخل الكمية" 
                        class="w-full px-4 py-3 text-gray-700 bg-gray-50 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <!-- السعر -->
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag ml-2"></i>
                        السعر
                    </label>
                    <input type="number" name="price" required placeholder="أدخل السعر" 
                        class="w-full px-4 py-3 text-gray-700 bg-gray-50 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                        <i class="fas fa-plus-circle ml-2"></i>
                        إضافة الكتاب
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const yearSelect = document.getElementById('yearSelect');
            const semesterSelect = document.getElementById('semesterSelect');
            const bookSelect = document.getElementById('bookSelect');
            const loadingIndicator = document.getElementById('loading');
            const resultsDiv = document.getElementById('results');
            const totalQuantityEl = document.getElementById('totalQuantity');
            const currentQuantityEl = document.getElementById('currentQuantity');
            const successMessage = document.getElementById('successMessage');
            const messageText = document.getElementById('messageText');
            
            // عرض رسالة النجاح إذا كانت موجودة في الجلسة
            <?php if(session('message')): ?>
                messageText.textContent = "<?php echo e(session('message')); ?>";
                successMessage.classList.remove('hidden');
                
                // إخفاء الرسالة بعد 5 ثوان
                setTimeout(() => {
                    successMessage.classList.add('hidden');
                }, 5000);
            <?php endif; ?>
            
            // دالة لجلب البيانات من قاعدة البيانات
            function fetchBookData() {
                const year = yearSelect.value;
                const semester = semesterSelect.value;
                
                
                if (year && semester ) {
                    // إظهار مؤشر التحميل
                    loadingIndicator.classList.remove('hidden');
                    resultsDiv.classList.add('hidden');
                    
                    // إرسال طلب AJAX إلى الخادم
                    fetch(`/fetch-book-data?year=${year}&sem=${semester}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                totalQuantityEl.textContent = data.total_quantity;
                                currentQuantityEl.textContent = data.current_quantity;
                                resultsDiv.classList.remove('hidden');
                            } else {
                                resultsDiv.classList.add('hidden');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            resultsDiv.classList.add('hidden');
                        })
                        .finally(() => {
                            loadingIndicator.classList.add('hidden');
                        });
                } else {
                    resultsDiv.classList.add('hidden');
                }
            }
            
            // إضافة مستمعي الأحداث للقوائم المنسدلة
            yearSelect.addEventListener('change', fetchBookData);
            semesterSelect.addEventListener('change', fetchBookData);
            bookSelect.addEventListener('change', fetchBookData);
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\web\program\resources\views/test.blade.php ENDPATH**/ ?>