<x-app-layout>
    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">مدیریت کاربران</h2>
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm text-blue-600 hover:underline">
                    ← بازگشت به پنل
                </a>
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

            {{-- Search & filter --}}
            <form method="GET" action="{{ route('admin.users') }}"
                  class="flex flex-wrap gap-3 mb-6">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="جستجو بر اساس نام یا ایمیل..."
                       class="border border-gray-300 rounded-lg px-4 py-2 text-sm flex-1 min-w-48 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                <select name="role"
                        class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">همه نقش‌ها</option>
                    <option value="user"  {{ request('role') === 'user'  ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                    جستجو
                </button>

                @if(request()->hasAny(['search', 'role']))
                    <a href="{{ route('admin.users') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                        پاک‌کردن فیلتر
                    </a>
                @endif
            </form>

            {{-- Table --}}
            <div class="bg-white shadow-sm rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-4 text-right font-semibold text-gray-600">کاربر</th>
                            <th class="p-4 text-right font-semibold text-gray-600">ایمیل</th>
                            <th class="p-4 text-right font-semibold text-gray-600">وضعیت</th>
                            <th class="p-4 text-right font-semibold text-gray-600">تاریخ عضویت</th>
                            <th class="p-4 text-right font-semibold text-gray-600">نقش</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $user->getAvatarUrl() }}"
                                         alt="{{ $user->name }}"
                                         class="w-10 h-10 rounded-full object-cover border">
                                    <span class="font-medium text-gray-800">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="p-4 text-gray-600">{{ $user->email }}</td>
                            <td class="p-4">
                                @if($user->hasVerifiedEmail())
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">تأیید شده</span>
                                @else
                                    <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded-full text-xs">تأیید نشده</span>
                                @endif
                            </td>
                            <td class="p-4 text-gray-500 text-xs">
                                {{ $user->created_at->diffForHumans() }}
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.users.role', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role"
                                            onchange="this.form.submit()"
                                            class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm
                                                   focus:ring-2 focus:ring-purple-500
                                                   {{ $user->isAdmin() ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-700' }}">
                                        <option value="user"  {{ $user->role === 'user'  ? 'selected' : '' }}>User</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-400">
                                کاربری یافت نشد.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $users->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
