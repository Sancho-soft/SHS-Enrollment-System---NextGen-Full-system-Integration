<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    @if (request()->routeIs('student.profile.edit'))
        <form method="POST" action="{{ route('student.profile.avatar') }}" enctype="multipart/form-data" class="mb-3">
            @csrf
            <div class="mb-3">
                <label for="avatar" class="form-label">Profile Picture</label>
                <input id="avatar" name="avatar" type="file" class="form-control">
                @error('avatar')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    @endif

    <form method="post" action="{{ route('profile.update') }}" class="mt-4" enctype="multipart/form-data">
        @csrf
        @method('patch')

        @if (!request()->routeIs('student.profile.edit'))
        <div class="mb-3">
            <label for="avatar" class="form-label">Profile Picture</label>
            <input id="avatar" name="avatar" type="file" class="form-control" accept="image/*">
            @error('avatar')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
            <div class="mt-3">
                <img id="avatar-preview" src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('img/default-avatar.png') }}" alt="Avatar Preview" style="max-width: 120px; max-height: 120px; border-radius: 50%; border: 2px solid #ccc; display: block; margin-bottom: 10px;" onerror="this.onerror=null;this.src='{{ asset('img/default-avatar.png') }}';">
                <button id="apply-image-btn" type="submit" class="btn btn-success" style="display:none;">Apply Image</button>
            </div>
        </div>
        @endif
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var avatarInput = document.getElementById('avatar');
                var preview = document.getElementById('avatar-preview');
                var applyBtn = document.getElementById('apply-image-btn');
                if (avatarInput) {
                    avatarInput.addEventListener('change', function(event) {
                        if (avatarInput.files && avatarInput.files[0]) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                preview.src = e.target.result;
                                applyBtn.style.display = 'inline-block';
                            }
                            reader.readAsDataURL(avatarInput.files[0]);
                        } else {
                            preview.src = '{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('img/default-avatar.png') }}';
                            applyBtn.style.display = 'none';
                        }
                    });
                }
            });
        </script>

        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            @error('name')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username" />
             @error('email')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="btn btn-link p-0 text-decoration-none">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-success">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-4">
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-muted"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
