<x-app-layout>
    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">پنل مدیریت</h2>

            {{-- Stats cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-blue-500 text-white p-6 rounded-xl shadow">
                    <p class="text-4xl font-bold">{{ $stats['total_users'] }}</p>
                    <p class="mt-1 text-blue-100">کل کاربران</p>
                </div>
                <div class="bg-purple-500 text-white p-6 rounded-xl shadow">
                    <p class="text-4xl font-bold">{{ $stats['admins'] }}</p>
                    <p class="mt-1 text-purple-100">ادمین‌ها</p>
                </div>
                <div class="bg-green-500 text-white p-6 rounded-xl shadow">
                    <p class="text-4xl font-bold">{{ $stats['verified'] }}</p>
                    <p class="mt-1 text-green-100">تأیید شده</p>
                </div>
                <div class="bg-amber-500 text-white p-6 rounded-xl shadow">
                    <p class="text-4xl font-bold">{{ $stats['recent'] }}</p>
                    <p class="mt-1 text-amber-100">۷ روز اخیر</p>
                </div>
            </div>

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex gap-4">
                <a href="{{ route('admin.users') }}"
                   class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-3 rounded-lg transition">
                    مدیریت کاربران
                </a>
                <a href="{{ route('dashboard') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg transition">
                    بازگشت به داشبورد
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
