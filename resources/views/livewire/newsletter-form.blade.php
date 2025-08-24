<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-500 via-purple-500 to-pink-300 p-6">
    <div class="w-full max-w-md">

<center>
    @if ($successMessage)
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        x-transition
        class="bg-green-200 text-green-800 p-3 mb-4 rounded shadow-md"
    >
        {{ $successMessage }}
    </div>
    @endif
</center>



    <form wire:submit.prevent="subscribe"
        class="bg-pink-400 border border-pink-400 backdrop-blur-sm rounded-2xl p-6">

            <center>
        <h1 class="text-2xl font-extrabold text-white-800 mb-5 tracking-wide drop-shadow-sm">
                Newsletter Subscription Form
            </h1>
            </center>

            {{-- Name Input --}}
            <div class="mb-4 text-left">
            <label for="name" class="block text-md font-semibold text-white mb-1 text-left">Name</label>

                <input type="text" id="name" wire:model.live.debounce.500ms="name"
                    placeholder="Enter name"
                    class="w-full p-3 rounded-lg border border-pink-400 shadow-inner bg-gradient-to-tr from-pink-50 to-fuchsia-100 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500 transition-all" />
                @error('name')
                    <span class="text-red-600 text-sm font-medium mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Email Input --}}
            <div class="mb-6 text-left">
                <label for="email" class="block text-md font-semibold text-white-800 mb-1">Email</label>
                <input type="email" id="email" wire:model.live.debounce.500ms="email"
                    placeholder="Enter email"
                    class="w-full p-3 rounded-lg border border-pink-400 shadow-inner bg-gradient-to-tr from-pink-50 to-fuchsia-100 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500 transition-all" />
                @error('email')
                    <span class="text-red-600 text-sm font-medium mt-1 block">{{ $message }}</span>
                @enderror

                {{-- ✅ Valid email feedback --}}
            @if ($email && !$errors->has('email'))
        <div style="color: #63eb82; padding: 12px;  font-weight: 600; font-size: 14px;"
                        x-data="{ show: true }"
                        x-show="show"
                        x-init="setTimeout(() => show = false, 5000)">
                The email address is valid.
        </div>
    @endif
            </div>

            {{-- Submit Button --}}
            <center>
            <button type="submit"
                class="px-10 py-3 bg-green-500  hover:bg-green-600 text-white font-semibold text-sm rounded-lg shadow-md transition-all duration-200">
                Subscribe
            </button>
        </form>
    </center>

    </div>
</div>


<script>
    window.addEventListener('clearSuccessMessage', event => {
        this.successMessage = true;
    });
</script>
