<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Register | User Post Management</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10">

    <div class="w-full max-w-xl">

        {{-- Branding --}}
        <div class="mb-8 text-center">

            <div
                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-200">
                <i class="fa-solid fa-layer-group text-2xl"></i>
            </div>

            <h1 class="mt-5 text-2xl font-bold tracking-tight text-slate-900">
                Create Your Account
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Register to get started with User Post Management.
            </p>

        </div>

        {{-- Registration Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">

                @csrf

                {{-- Full Name --}}
                <div>

                    <label for="full_name" class="mb-2 block text-sm font-medium text-slate-700">
                        Full Name
                    </label>

                    <div class="relative">

                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-regular fa-user"></i>
                        </div>

                        <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}"
                            placeholder="Enter your full name" autocomplete="name" required
                            class="w-full rounded-xl border border-slate-200 py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">

                    </div>

                    @error('full_name')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Email --}}
                <div>

                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                        Email Address
                    </label>

                    <div class="relative">

                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-regular fa-envelope"></i>
                        </div>

                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            placeholder="Enter your email" autocomplete="email" required
                            class="w-full rounded-xl border border-slate-200 py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">

                    </div>

                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Password --}}
                <div>

                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                        Password
                    </label>

                    <div class="relative">

                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-solid fa-lock"></i>
                        </div>

                        <input type="password" name="password" id="password" placeholder="Enter your password"
                            autocomplete="new-password" required
                            class="w-full rounded-xl border border-slate-200 py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">

                    </div>

                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Location Section --}}
                <div class="border-t border-slate-100 pt-5">

                    <div class="mb-4">
                        <h3 class="text-sm font-semibold text-slate-900">
                            Location Details
                        </h3>

                        <p class="mt-1 text-xs text-slate-500">
                            Select your country, state and city.
                        </p>
                    </div>

                    <div class="space-y-4">

                        {{-- Country --}}
                        <div>

                            <label for="country" class="mb-2 block text-sm font-medium text-slate-700">
                                Country
                            </label>

                            <select name="country" id="country" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">

                                <option value="">Select Country</option>

                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}"
                                        {{ old('country') == $country->id ? 'selected' : '' }}>
                                        {{ $country->country }}
                                    </option>
                                @endforeach

                            </select>

                            @error('country')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- State --}}
                        <div>

                            <label for="state" class="mb-2 block text-sm font-medium text-slate-700">
                                State
                            </label>

                            <select name="state" id="state" required disabled
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 disabled:cursor-not-allowed">

                                <option value="">Select State</option>

                            </select>

                            @error('state')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- City --}}
                        <div>

                            <label for="city" class="mb-2 block text-sm font-medium text-slate-700">
                                City
                            </label>

                            <select name="city" id="city" required disabled
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 disabled:cursor-not-allowed">

                                <option value="">Select City</option>

                            </select>

                            @error('city')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- General Validation Errors --}}
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>

                            <div>
                                <p class="font-semibold">Please check the following:</p>

                                <ul class="mt-2 list-disc space-y-1 pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                    </div>
                @endif

                {{-- Submit --}}
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-100">

                    Create Account
                    <i class="fa-solid fa-arrow-right text-xs"></i>

                </button>

            </form>

            {{-- Login Link --}}
            <div class="mt-6 border-t border-slate-100 pt-5 text-center">

                <p class="text-sm text-slate-500">
                    Already have an account?

                    <a href="{{ route('login.index') }}"
                        class="font-semibold text-indigo-600 transition hover:text-indigo-700">
                        Sign In
                    </a>
                </p>

            </div>

        </div>

        {{-- Footer --}}
        <p class="mt-8 text-center text-xs text-slate-400">
            © {{ date('Y') }} User Post Management. All rights reserved.
        </p>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Country / State / City AJAX --}}
    <script>
        $(document).ready(function() {

            const stateUrl = "{{ url('/get-states') }}";
            const cityUrl = "{{ url('/get-city') }}";

            // Country Change
            $('#country').change(function() {

                let countryId = $(this).val();

                $('#state').html('<option value="">Select State</option>')
                    .prop('disabled', true);

                $('#city').html('<option value="">Select City</option>')
                    .prop('disabled', true);

                if (!countryId) return;

                $('#state').html('<option value="">Loading...</option>');

                $.ajax({
                    url: stateUrl + '/' + encodeURIComponent(countryId),
                    type: 'GET',

                    success: function(data) {

                        $('#state').html('<option value="">Select State</option>');

                        $.each(data, function(key, value) {
                            $('#state').append(
                                $('<option>', {
                                    value: value.id,
                                    text: value.state
                                })
                            );
                        });

                        $('#state').prop('disabled', false);
                    },

                    error: function() {
                        $('#state').html('<option value="">Unable to load states</option>');
                    }
                });

            });

            // State Change
            $('#state').change(function() {

                let stateId = $(this).val();

                $('#city').html('<option value="">Select City</option>')
                    .prop('disabled', true);

                if (!stateId) return;

                $('#city').html('<option value="">Loading...</option>');

                $.ajax({
                    url: cityUrl + '/' + encodeURIComponent(stateId),
                    type: 'GET',

                    success: function(data) {

                        $('#city').html('<option value="">Select City</option>');

                        $.each(data, function(key, value) {
                            $('#city').append(
                                $('<option>', {
                                    value: value.id,
                                    text: value.city
                                })
                            );
                        });

                        $('#city').prop('disabled', false);
                    },

                    error: function() {
                        $('#city').html('<option value="">Unable to load cities</option>');
                    }
                });

            });

        });
    </script>

</body>

</html>
