<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            داشبورد
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Profile card --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center gap-4">
                        <img src="{{ auth()->user()->getAvatarUrl() }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-16 h-16 rounded-full object-cover border">
                        <div>
                            <h3 class="text-lg font-bold">
                                سلام {{ auth()->user()->name }}!
                            </h3>
                            <p class="text-gray-500 text-sm">
                                نقش:
                                <span class="font-medium {{ auth()->user()->isAdmin() ? 'text-purple-600' : 'text-blue-600' }}">
                                    {{ auth()->user()->isAdmin() ? 'ادمین' : 'کاربر' }}
                                </span>
                            </p>
                            @unless(auth()->user()->hasVerifiedEmail())
                                <p class="text-sm text-amber-600 mt-1">
                                    ایمیل شما هنوز تأیید نشده است.
                                </p>
                            @endunless
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('profile.edit') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition">
                            ویرایش پروفایل
                        </a>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg text-sm hover:bg-purple-700 transition">
                                پنل مدیریت
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
