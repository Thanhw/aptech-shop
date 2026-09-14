<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>
        @yield('title', 'Aptech Shop - Sàn mua bán đồ cũ')
    </title>

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="bg-gray-50 text-gray-900 font-sans min-h-screen flex flex-col">


@include('partials.navbar')


<main class="flex-1">

    @hasSection('hero')

        @yield('hero')

    @endif


    <div class="max-w-7xl mx-auto px-4 py-5">


        {{-- THÔNG BÁO THÀNH CÔNG --}}
        @if(session('success'))

            <div
                class="mb-4 bg-green-50
                       border border-green-200
                       text-green-700 text-sm
                       px-4 py-3 rounded-lg"
            >

                {{ session('success') }}

            </div>

        @endif


        {{-- THÔNG BÁO LỖI --}}
        @if(session('error'))

            <div
                class="mb-4 bg-red-50
                       border border-red-200
                       text-red-700 text-sm
                       px-4 py-3 rounded-lg"
            >

                {{ session('error') }}

            </div>

        @endif


        {{-- LỖI VALIDATION --}}
        @if($errors->any())

            <div
                class="mb-4 bg-red-50
                       border border-red-200
                       text-red-700 text-sm
                       px-4 py-3 rounded-lg"
            >

                <ul class="list-disc pl-5 space-y-0.5">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        @yield('content')

    </div>

</main>


@include('partials.footer')

@stack('scripts')

</body>

</html>