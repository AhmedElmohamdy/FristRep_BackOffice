<x-guest-layout>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        {{-- Email --}}
        <div>
            <input id="email" type="email" name="email" required autofocus
                class="w-full border-b-2 border-gray-300 focus:border-black focus:ring-0 px-0 py-2 text-sm"
                placeholder="Email address">
        </div>

        {{-- Password --}}
        <div class="relative">
            <input id="login_password" type="password" name="password" required
                class="w-full border-b-2 border-gray-300 focus:border-black focus:ring-0 px-0 py-2 text-sm pr-10"
                placeholder="Password">

            <button type="button" onclick="togglePassword('login_password', this)"
                class="absolute right-0 top-2 text-gray-500">
                👁
            </button>
        </div>


        <button type="submit"
            class="w-full bg-black text-white py-3 rounded-full text-sm font-semibold hover:bg-gray-900 transition">
            Sign In
        </button>
    </form>

</x-guest-layout>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            button.textContent = "🚫"
        } else {
            input.type = "password";
            button.textContent = "👁";
        }
    }
</script>
