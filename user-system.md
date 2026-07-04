موضوع و محتوای جلسه:
پروژه سیستم کاربری

ساخت User System کامل با Laravel

تمام مفاهیم Auth و Authorization را در یک پروژه واقعی
تجربه عملی + کد آماده

مدت زمان

۹۰ دقیقه

سطح

متوسط
=======
هدف پروژه
چه می سازیم؟

یک سیستم کاربری کامل با
ثبت نام، ورود، پروفایل و مدیریت نقش ها

Register
Login
Profile
Roles
=======
قابلیت ها
ویژگی های پروژه
Authentication
• ثبت نام با Validation
• ورود با Remember Me
• خروج امن
• تأیید ایمیل
Profile Management
• ویرایش اطلاعات
• تغییر پسورد
• آپلود آواتار
• حذف اکانت
Role System
• نقش Admin و User
• پنل مدیریت ادمین
• لیست کاربران
• تغییر نقش کاربران
Security
• CSRF Protection
• Rate Limiting
• Password Hashing
• Session Security
=======
گام ۱
راه اندازی پروژه
BASH
# ایجاد پروژه جدید
composer create-project laravel/laravel user-system

cd user-system

# نصب Breeze
composer require laravel/breeze --dev
php artisan breeze:install blade

# نصب وابستگی های فرانت اند
npm install
npm run build

# تنظیم دیتابیس در .env
# DB_CONNECTION=mysql
# DB_DATABASE=user_system

# اجرای مایگریشن ها
php artisan migrate
=======
گام ۲
افزودن فیلد role به User
BASH
php artisan make:migration add_role_to_users_table
PHP - MIGRATION
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['user', 'admin'])->default('user')->after('email');
        $table->string('avatar')->nullable()->after('role');
        $table->string('phone')->nullable()->after('avatar');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'avatar', 'phone']);
    });
}
=======
گام ۳
به روزرسانی User Model
PHP - USER.PHP
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helper Methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getAvatarUrl(): string
    {
        return $this->avatar 
            ? asset('storage/' . $this->avatar)
            : asset('images/default-avatar.png');
    }
}
=======
گام ۴
Middleware برای Admin
BASH
php artisan make:middleware AdminMiddleware
PHP - ADMINMIDDLEWARE.PHP
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isAdmin()) {
            abort(403, 'دسترسی غیرمجاز');
        }

        return $next($request);
    }
}
PHP - BOOTSTRAP/APP.PHP
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
=======
گام ۵
تعریف Route ها
PHP - ROUTES/WEB.PHP
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

// Route های کاربران لاگین شده
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // پروفایل
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
});

// پنل ادمین
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
});

require __DIR__.'/auth.php';
=======
گام ۶
ProfileController
PHP - PROFILECONTROLLER.PHP
class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return back()->with('status', 'profile-updated');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        // حذف آواتار قبلی
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // ذخیره آواتار جدید
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return back()->with('status', 'avatar-updated');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
=======
گام ۷
AdminController
PHP - ADMINCONTROLLER.PHP
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'recent' => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function users(Request $request)
    {
        $users = User::query()
            ->when($request->search, fn($q, $search) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            )
            ->when($request->role, fn($q, $role) =>
                $q->where('role', $role)
            )
            ->latest()
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        // جلوگیری از حذف نقش ادمین از خود
        if ($user->id === auth()->id() && $request->role !== 'admin') {
            return back()->with('error', 'نمی توانید نقش خودتان را تغییر دهید');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', 'نقش کاربر با موفقیت تغییر کرد');
    }
}
=======
گام ۸
صفحه Dashboard
BLADE - DASHBOARD.BLADE.PHP
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">داشبورد</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center gap-4">
                        <img src="{{ auth()->user()->getAvatarUrl() }}" 
                             class="w-16 h-16 rounded-full object-cover">
                        <div>
                            <h3 class="text-lg font-bold">
                                سلام {{ auth()->user()->name }}!
                            </h3>
                            <p class="text-gray-500">
                                نقش: {{ auth()->user()->role }}
                            </p>
                        </div>
                    </div>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" 
                           class="mt-4 inline-block bg-purple-600 text-white px-4 py-2 rounded">
                            رفتن به پنل ادمین
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
=======
گام ۹
پنل مدیریت
BLADE - ADMIN/DASHBOARD.BLADE.PHP
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-bold mb-6">پنل مدیریت</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-blue-500 text-white p-6 rounded-lg">
                    <p class="text-3xl font-bold">{{ $stats['total_users'] }}</p>
                    <p>کل کاربران</p>
                </div>
                <div class="bg-purple-500 text-white p-6 rounded-lg">
                    <p class="text-3xl font-bold">{{ $stats['admins'] }}</p>
                    <p>ادمین ها</p>
                </div>
                <div class="bg-green-500 text-white p-6 rounded-lg">
                    <p class="text-3xl font-bold">{{ $stats['verified'] }}</p>
                    <p>تأیید شده</p>
                </div>
                <div class="bg-amber-500 text-white p-6 rounded-lg">
                    <p class="text-3xl font-bold">{{ $stats['recent'] }}</p>
                    <p>۷ روز اخیر</p>
                </div>
            </div>

            <a href="{{ route('admin.users') }}" 
               class="bg-slate-800 text-white px-6 py-3 rounded-lg">
                مدیریت کاربران
            </a>
        </div>
    </div>
</x-app-layout>
=======
گام ۱۰
لیست کاربران
BLADE - ADMIN/USERS.BLADE.PHP
<table class="w-full">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-right">کاربر</th>
            <th class="p-3 text-right">ایمیل</th>
            <th class="p-3 text-right">نقش</th>
            <th class="p-3 text-right">عملیات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr class="border-b">
            <td class="p-3">
                <div class="flex items-center gap-3">
                    <img src="{{ $user->getAvatarUrl() }}" 
                         class="w-10 h-10 rounded-full">
                    {{ $user->name }}
                </div>
            </td>
            <td class="p-3">{{ $user->email }}</td>
            <td class="p-3">
                <span class="px-2 py-1 rounded text-sm {{ $user->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-gray-100' }}">
                    {{ $user->role }}
                </span>
            </td>
            <td class="p-3">
                <form action="{{ route('admin.users.role', $user) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="role" onchange="this.form.submit()">
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}
=======
نکته
ایجاد کاربر ادمین
PHP - DATABASESEEDER.PHP
public function run(): void
{
    // ایجاد ادمین اصلی
    User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    // ایجاد کاربران تستی
    User::factory(20)->create();
}
BASH
php artisan db:seed
=======
ساختار
ساختار نهایی پروژه
user-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       └── User.php
├── database/
│   ├── migrations/
│   │   └── xxxx_add_role_to_users_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   └── users.blade.php
│   ├── profile/
│   │   └── edit.blade.php
│   └── dashboard.blade.php
└── routes/
    └── web.php
=======
خلاصه
آنچه ساختیم
Authentication کامل
✓ Register با Validation
✓ Login با Remember Me
✓ Logout امن
✓ Email Verification
Profile Management
✓ ویرایش اطلاعات
✓ آپلود آواتار
✓ تغییر پسورد
✓ حذف اکانت
Role System
✓ نقش های User/Admin
✓ Admin Middleware
✓ تغییر نقش کاربران
Admin Panel
✓ داشبورد با آمار
✓ لیست کاربران
✓ جستجو و فیلتر
✓ Pagination
=======
پیش نمایش
جلسه بعد: File Storage
مدیریت فایل در Laravel

آپلود، ذخیره، بازیابی — کار با فایل ها حرفه ای
=======
تبریک!

یک سیستم کاربری واقعی ساختید!
این پایه بسیاری از پروژه های وب است

«یادگیری با ساختن، بهترین نوع یادگیری است.»
=======
