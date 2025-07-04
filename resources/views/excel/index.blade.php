
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اکسل محصولات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            200: '#fecdd3',
                            300: '#fda4af',
                            400: '#fb7185',
                            500: '#f43f5e',
                            600: '#e11d48',
                            700: '#be123c',
                            800: '#9f1239',
                            900: '#881337',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-lg bg-white shadow-lg rounded-2xl p-6" dir="rtl">
        <h2 class="text-xl font-bold text-primary-600 mb-4">بروزرسانی قیمت محصولات</h2>
        <x-msg-handle />
        <form action="{{ route('excel.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <!-- آپلود تصویر -->
            <div>
                <label class="block text-sm font-medium text-gray-600">فایلCSV-utf8</label>
                <input type="file" name="excel" class="mt-1 block w-full border-gray-300 shadow-sm rounded-lg focus:border-primary-500 focus:ring-primary-500">
            </div>

            <!-- دکمه ارسال -->
            <div class="flex justify-between">
                <a href="{{ config('app.url') }}/dashboard/excel/convert">
                    تبدیل اکسل
                </a>
            </div>
                <br>
            <div class="flex justify-between">
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg shadow hover:bg-primary-700 transition">ثبت اکسل</button>

                <a href="{{ route('excel.export') }}">
                    <button type="button" class="bg-primary-700 text-white px-4 py-2 rounded-lg shadow hover:bg-primary-700 transition">دانلود قیمت‌های کنونی</button>
                </a>
            </div>
        </form>
    </div>

</body>
</html>
