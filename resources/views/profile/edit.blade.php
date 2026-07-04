<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ویرایش پروفایل
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Avatar section --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">تصویر پروفایل</h3>

                <div class="flex items-center gap-6">
                    <img id="avatar-preview"
                         src="{{ $user->getAvatarUrl() }}"
                         alt="{{ $user->name }}"
                         class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">

                    <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-3">
                            <input type="file" name="avatar" id="avatar" accept="image/*"
                                   class="block text-sm text-gray-500
                                          file:ml-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                          file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700
                                          hover:file:bg-blue-100"
                                   onchange="previewAvatar(this)">
                            @error('avatar')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <x-primary-button>ذخیره تصویر</x-primary-button>
                        </div>
                    </form>
                </div>

                @if(session('status') === 'avatar-updated')
                    <p class="mt-3 text-sm text-green-600">تصویر پروفایل با موفقیت به‌روزرسانی شد.</p>
                @endif
            </div>

            {{-- Profile info --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات پروفایل</h3>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    {{-- Name --}}
                    <div class="mb-4">
                        <x-input-label for="name" value="نام" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                      :value="old('name', $user->name)" required autofocus autocomplete="name" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <x-input-label for="email" value="آدرس ایمیل" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                      :value="old('email', $user->email)" required autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />

                        @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2 text-sm text-amber-600">
                                ایمیل شما تأیید نشده است.
                                <button form="send-verification" class="underline text-blue-600 hover:text-blue-700">
                                    ارسال مجدد ایمیل تأیید
                                </button>
                            </div>
                            <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                                @csrf
                            </form>
                        @endif
                    </div>

                    {{-- Phone --}}
                    <div class="mb-6">
                        <x-input-label for="phone" value="شماره تلفن" />
                        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                                      :value="old('phone', $user->phone)" autocomplete="tel" />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>ذخیره تغییرات</x-primary-button>

                        @if(session('status') === 'profile-updated')
                            <p class="text-sm text-green-600">ذخیره شد.</p>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Change password --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">تغییر رمز عبور</h3>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="current_password" value="رمز عبور فعلی" />
                        <x-text-input id="current_password" name="current_password" type="password"
                                      class="mt-1 block w-full" autocomplete="current-password" />
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="password" value="رمز عبور جدید" />
                        <x-text-input id="password" name="password" type="password"
                                      class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="password_confirmation" value="تکرار رمز عبور جدید" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                      class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>تغییر رمز</x-primary-button>

                        @if(session('status') === 'password-updated')
                            <p class="text-sm text-green-600">رمز عبور تغییر کرد.</p>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Delete account --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-red-700 mb-2">حذف اکانت</h3>
                <p class="text-sm text-gray-600 mb-4">
                    با حذف اکانت تمام داده‌های شما به‌طور دائمی پاک می‌شوند.
                </p>

                <x-danger-button
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                    حذف اکانت
                </x-danger-button>

                <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                    <form method="POST" action="{{ route('profile.destroy') }}" class="p-6" dir="rtl">
                        @csrf
                        @method('DELETE')

                        <h2 class="text-lg font-semibold text-gray-900">آیا مطمئن هستید؟</h2>
                        <p class="mt-1 text-sm text-gray-600">
                            برای تأیید رمز عبور خود را وارد کنید.
                        </p>

                        <div class="mt-4">
                            <x-input-label for="password_delete" value="رمز عبور" class="sr-only" />
                            <x-text-input id="password_delete" name="password" type="password"
                                          class="mt-1 block w-3/4" placeholder="رمز عبور" />
                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                        </div>

                        <div class="mt-6 flex justify-start gap-3">
                            <x-danger-button>حذف اکانت</x-danger-button>
                            <x-secondary-button x-on:click="$dispatch('close')">انصراف</x-secondary-button>
                        </div>
                    </form>
                </x-modal>
            </div>

        </div>
    </div>

    <script>
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    document.getElementById('avatar-preview').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
