<div class="max-w-lg mx-auto p-8 bg-white/90 dark:bg-zinc-900 backdrop-blur rounded-2xl shadow-2xl border border-gray-200 dark:border-zinc-700">
    <!-- Newsletter Form -->
    <form wire:submit.prevent="subscribe" class="space-y-6">

        <!-- Title -->
        <div class="text-center space-y-2">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 tracking-tight">
                📬 Join Our Newsletter
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Stay updated with the latest news & offers.</p>
        </div>

        <!-- Name Input -->
        <div class="space-y-1">
            <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 tracking-wide">
                👤 Full Name
            </label>
            <input type="text" id="name" wire:model.live="name"
                   placeholder="Enter your full name"
                   class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-zinc-600 bg-gray-50 dark:bg-zinc-800 text-gray-900 dark:text-gray-100
                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 ease-in-out
                          placeholder-gray-400 dark:placeholder-gray-500">
            @error('name')
                <span class="block text-red-600 text-sm font-medium bg-red-50 dark:bg-red-900/40 px-3 py-1.5 rounded-lg">
                    ⚠️ {{ $message }}
                </span>
            @enderror
        </div>

        <!-- Email Input -->
        <div class="space-y-1">
            <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 tracking-wide">
                📧 Email Address
            </label>
            <input type="email" id="email" wire:model.live="email"
                   placeholder="example@email.com"
                   class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-zinc-600 bg-gray-50 dark:bg-zinc-800 text-gray-900 dark:text-gray-100
                          focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition duration-200 ease-in-out
                          placeholder-gray-400 dark:placeholder-gray-500">
            @error('email')
                <span class="block text-red-600 text-sm font-medium bg-red-50 dark:bg-red-900/40 px-3 py-1.5 rounded-lg">
                    ⚠️ {{ $message }}
                </span>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 hover:from-pink-600 hover:to-indigo-600
                       text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition-transform duration-300 hover:scale-[1.02]">
            🚀 Subscribe Now
        </button>
    </form>

    <!-- Success Message -->
    @if ($successMessage)
        <div x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 5000)"
             x-show="show"
             class="mt-5 p-4 bg-green-500/90 text-white text-center font-medium rounded-xl shadow-lg">
            🎉 {{ $successMessage }}
        </div>
    @endif
</div>
