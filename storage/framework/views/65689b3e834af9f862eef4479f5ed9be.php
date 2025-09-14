 


    <?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
            <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
            <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9fafb;
        }
        .header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .table-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .stat-card {
            transition: transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        .pagination .active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .action-btn {
            transition: all 0.3s ease;
        }
        .action-btn:hover {
            transform: scale(1.05);
        }
        [dir="rtl"] .rotate-icon {
            transform: rotate(180deg);
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #888;
            font-size: 1.1rem;
        }
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .search-box {
            transition: all 0.3s ease;
        }
        .search-box:focus-within {
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.3);
        }
        .connect-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .connect-1 { background-color: #FFE4E6; color: #E11D48; }
        .connect-2 { background-color: #FEF3C7; color: #D97706; }
        .connect-3 { background-color: #D1FAE5; color: #059669; }
        .connect-4 { background-color: #DBEAFE; color: #2563EB; }
        .connect-5 { background-color: #EDE9FE; color: #7C3AED; }
    </style>
         <?php $__env->slot('header', null, []); ?> 
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <?php echo e(__('dextar number')); ?>

            </h2>
         <?php $__env->endSlot(); ?>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- بطاقات الإحصائيات -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="stat-card bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-white/20">
                                <i class="fas fa-cubes text-xl"></i>
                            </div>
                            <div class="mr-4">
                                <h3 class="text-sm font-medium">إجمالي الكتب</h3>
                                <div class="text-2xl mx-2 font-bold"><?php echo e($data->sum('totel_quantity')); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-white/20">
                                <i class="fas fa-boxes text-xl"></i>
                            </div>
                            <div class="mr-4">
                                <h3 class="text-sm font-medium">الكمية المتاحة</h3>
                                <div class="text-2xl mx-2 font-bold"><?php echo e($data->sum('current_quantity')); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-white/20">
                                <i class="fas fa-shopping-cart text-xl"></i>
                            </div>
                            <div class="mr-4">
                                <h3 class="text-sm font-medium">الكمية المباعة</h3>
                                <div class="text-2xl mx-2 font-bold"><?php echo e($data->sum('totel_quantity') - $data->sum('current_quantity')); ?>

                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-white/20">
                                <i class="fas fa-money-bill-wave text-xl"></i>
                            </div>
                            <div class="mr-4">
                                <h3 class="text-sm font-medium">إجمالي القيمة</h3>
                                <div class="text-2xl mx-2 font-bold">
                                     ج.م
                                    <?php $sellitem=0 ?>
                                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $sellitem= $sellitem +( $item->price * ($item->totel_quantity - $item->current_quantity)) ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($sellitem); ?>

                                </div>
                            </div>
                            <div class="mr-4">
                                <h3 class="text-sm font-medium"> إجمالي القيمة المتاح </h3>
                                <div class="text-2xl mx-2 font-bold">
                                     ج.م
                                    <?php $avitem=0 ?>
                                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $avitem= $avitem +( $item->price * ( $item->current_quantity)) ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($avitem); ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <!-- عناصر التحكم -->
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                            <div class="relative w-full md:w-64">
                                <input type="text" id="search-input" placeholder="ابحث في البيانات..." class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <div class="absolute left-3 top-2.5 text-gray-400">
                                    <i class="fas fa-search"></i>
                                </div>
                            </div>
                            
                            <div class="flex gap-3">
                                <!-- <select class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="all">جميع الكتب</option>
                                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    
                                </select> -->
                                
                                <!-- <select class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="all">جميع السنوات</option>
                                    <option value="1">السنة الأولى</option>
                                    <option value="2">السنة الثانية</option>
                                    <option value="3">السنة الثالثة</option>
                                    <option value="4">السنة الرابعة</option>
                                </select> -->
                                
                                <a href="<?php echo e(route('dextarAdd')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                                    <i class="fas fa-download ml-2"></i>
                                    تصدير
                                </a>
                            </div>
                        </div>
                     
                        <!-- جدول البيانات -->
                        <div class="table-container">
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(0)">
                                            <div class="flex items-center">
                                                المعرف
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(1)">
                                            <div class="flex items-center">
                                                اسم الكتاب
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(2)">
                                            <div class="flex items-center">
                                                السنة الدراسية
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(3)">
                                            <div class="flex items-center">
                                                الترم
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(4)">
                                            <div class="flex items-center">
                                                الكمية المستلمة
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(5)">
                                            <div class="flex items-center">
                                                الكمية المتاحة
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(6)">
                                            <div class="flex items-center">
                                                الكمية المباعة
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(7)">
                                            <div class="flex items-center">
                                                السعر المباع
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(7)">
                                            <div class="flex items-center">
                                                 السعر المستلم
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer" onclick="sortTable(7)">
                                            <div class="flex items-center">
                                                الحاله
                                                <i class="fas fa-sort ml-2 text-gray-400"></i>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if(count($data) > 0): ?>
                                        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white"><?php echo e($item->id); ?></td>
                                                <td class="px-6 py-4">
                                                    <?php echo e($item->name); ?> 
                                                </td>
                                                <td class="px-6 py-4">
                                                    <?php if($item->year == 1): ?>
                                                        السنة الأولى
                                                    <?php elseif($item->year == 2): ?>
                                                        السنة الثانية
                                                    <?php elseif($item->year == 3): ?>
                                                        السنة الثالثة
                                                    <?php elseif($item->year == 4): ?>
                                                        السنة الرابعة
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <?php if($item->sem == 1): ?>
                                                        الترم الأول
                                                    <?php elseif($item->sem == 2): ?>
                                                        الترم الثاني
                                                    <?php endif; ?>
                                                </td>
                                                
                                                
                                                
                                                <td class="px-6 py-4 font-bold"><?php echo e($item->totel_quantity); ?></td>
                                                <td class="px-6 py-4">
                                                    <span class="font-bold <?php echo e($item->current_quantity < 10 ? 'text-red-600' : 'text-green-600'); ?>">
                                                        <?php echo e($item->current_quantity); ?>

                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 font-bold text-blue-600"><?php echo e($item->totel_quantity - $item->current_quantity); ?></td>
                                                <td class="px-6 py-4 font-bold"><?php echo e($item->price); ?> ج.م</td>
                                                <td class="px-6 py-4 font-bold"><?php echo e($item->price *  $item->current_quantity); ?> ج.م</td>
                                                <td class="px-6 py-4 font-bold ">
                                                    <?php if($item->current_quantity == 0): ?>
                                                        <span class="text-red-600">الكتاب خلص</span>
                                                    <?php else: ?>
                                                        <span class="text-green-600">الكتاب موجود</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                            <td colspan="8">
                                                <div class="no-data">
                                                    <i class="fas fa-database" style="font-size: 3rem; margin-bottom: 15px;"></i>
                                                    <p>لا توجد بيانات لعرضها</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- الترقيم -->
                        <div class="flex items-center justify-between pt-4 mt-6 border-t border-gray-200 dark:border-gray-700">
                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                عرض <span class="font-semibold text-gray-900 dark:text-white">1-<?php echo e(count($data)); ?></span> من <span class="font-semibold text-gray-900 dark:text-white"><?php echo e(count($data)); ?></span>
                            </span>
                            <div class="inline-flex gap-1">
                                <button class="flex items-center justify-center px-3 h-8 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                    السابق
                                </button>
                                <button class="flex items-center justify-center px-3 h-8 text-sm font-medium text-white bg-blue-600 border border-gray-300 rounded-lg hover:bg-blue-700 dark:bg-blue-500 dark:border-gray-700 dark:text-white">
                                    1
                                </button>
                                <button class="flex items-center justify-center px-3 h-8 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                    التالي
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // البحث في الجدول
            document.getElementById('search-input').addEventListener('keyup', function() {
                const searchText = this.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const cells = row.querySelectorAll('td');
                    let found = false;
                    
                    cells.forEach(cell => {
                        if (cell.textContent.toLowerCase().includes(searchText)) {
                            found = true;
                        }
                    });
                    
                    row.style.display = found ? '' : 'none';
                });
            });
            
            // فرز الجدول
            function sortTable(columnIndex) {
                const table = document.querySelector('table');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const isNumeric = columnIndex === 0 || columnIndex === 4 || columnIndex === 5 || columnIndex === 6 || columnIndex === 7;
                
                // تحديد اتجاه الفرز
                const currentDir = table.getAttribute('data-sort-dir') || 'asc';
                const newDir = currentDir === 'asc' ? 'desc' : 'asc';
                table.setAttribute('data-sort-dir', newDir);
                
                rows.sort((a, b) => {
                    let aValue = a.cells[columnIndex].textContent.trim();
                    let bValue = b.cells[columnIndex].textContent.trim();
                    
                    // إزالة الرموز غير الرقمية للأعمدة الرقمية
                    if (isNumeric) {
                        aValue = aValue.replace(/[^\d.]/g, '');
                        bValue = bValue.replace(/[^\d.]/g, '');
                    }
                    
                    let comparison = 0;
                    
                    if (isNumeric) {
                        comparison = parseFloat(aValue || 0) - parseFloat(bValue || 0);
                    } else {
                        comparison = aValue.localeCompare(bValue, 'ar');
                    }
                    
                    return newDir === 'asc' ? comparison : -comparison;
                });
                
                // إزالة الصفوف الحالية
                while (tbody.firstChild) {
                    tbody.removeChild(tbody.firstChild);
                }
                
                // إضافة الصفوف المرتبة
                rows.forEach(row => tbody.appendChild(row));
                
                // تحديث أيقونات الفرز
                document.querySelectorAll('th i').forEach(icon => {
                    icon.className = 'fas fa-sort ml-2 text-gray-400';
                });
                
                const currentHeader = document.querySelectorAll('th')[columnIndex];
                const icon = currentHeader.querySelector('i');
                if (icon) {
                    icon.className = newDir === 'asc' 
                        ? 'fas fa-sort-up ml-2 text-blue-500' 
                        : 'fas fa-sort-down ml-2 text-blue-500';
                }
            }
            
            // تصفية حسب نوع الكتاب
            document.querySelectorAll('select')[0].addEventListener('change', function() {
                const filterValue = this.value;
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    if (filterValue === 'all') {
                        row.style.display = '';
                        return;
                    }
                    
                    const bookType = row.cells[1].textContent.toLowerCase();
                    if (bookType.includes(`connect ${filterValue}`)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
            
            // تصفية حسب السنة الدراسية
            document.querySelectorAll('select')[1].addEventListener('change', function() {
                const filterValue = this.value;
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    if (filterValue === 'all') {
                        row.style.display = '';
                        return;
                    }
                    
                    const yearText = row.cells[2].textContent.toLowerCase();
                    const yearMap = {'1': 'الأولى', '2': 'الثانية', '3': 'الثالثة', '4': 'الرابعة'};
                    
                    if (yearText.includes(yearMap[filterValue])) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        </script>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\web\program\resources\views/data.blade.php ENDPATH**/ ?>