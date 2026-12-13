<section>
    <header>
        <h2 class="text-xl font-semibold text-white">
            {{ __('Update Password') }}
        </h2>

        <p class="dashboard-subtitle">
            Use a strong password containing at least 15 characters. 
            Your current password and previous five passwords cannot be reused.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div class="achievement-field">
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="achievement-input" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="achievement-field">
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="achievement-input" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="achievement-field">
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="achievement-input" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="achievement-primary-button">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p role="status" class="text-sm text-green-400">
                    {{ __('Your password has been updated successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
