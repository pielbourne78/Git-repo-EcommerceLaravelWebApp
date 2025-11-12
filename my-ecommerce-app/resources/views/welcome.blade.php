<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
         <!-- Inline CSS -->
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            line-height: 1.6;
            background: linear-gradient(135deg, #4986c0ff 0%, #68b1d3ff 100%);
            color: #e0e0e0;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        h1, h2, h3, h4, h5, h6 {
            margin: 0;
            font-weight: 600;
            color: #fcfbf7ff;
        }

        img, video {
            max-width: 100%;
            height: auto;
            display: block;
        }

        button, input, select, textarea {
            font-family: inherit;
            font-size: inherit;
            color: inherit;
        }

        /* Utility classes */
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .justify-center { justify-content: center; }
        .w-full { width: 100%; }
        .h-full { height: 100%; }
        .min-h-screen { min-height: 100vh; }
        .p-6 { padding: 1.5rem; }
        .px-5 { padding-left: 1.25rem; padding-right: 1.25rem; }
        .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .text-white { color: #130606ff; }
        .text-black { color: #000; }
        .bg-white { background-color: #fff; }
        .bg-black { background-color: #000; }
        .bg-red { background-color: #96948eff; }
        .rounded { border-radius: 0.375rem; }
        .rounded-full { border-radius: 9999px; }
        .border { border: 2px solid #eeebe1ff; }
        .shadow { box-shadow: 0 8px 32px rgba(212, 175, 55, 0.2); }
        .text-center { text-align: center; }

        /* Memorabilia theme specific */
        .hero-section {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            border: 2px solid #ebe9e5ff;
            border-radius: 12px;
            padding: 3rem 2rem;
            backdrop-filter: blur(10px);
        }

        .collectibles-badge {
            display: inline-block;
            background: #b9b7afff;
            color: #1a1a2e;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .premium-button {
            background: linear-gradient(135deg, #99978fff 0%, #818181ff 100%);
            color: #1a1a2e;
            padding: 0.75rem 2rem;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(66, 64, 58, 0.4);
        }

        .premium-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(179, 163, 101, 0.6);
        }

        .nav-links a {
            color: #e0e0e0;
            border: 1px solid #78cbceff;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: inline-block;
            margin: 0 0.5rem;
        }

        .nav-links a:hover {
            background: #d4af37;
            color: #1a1a2e;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
        }

        /* Responsive example */
        @media (min-width: 1024px) {
            .lg\:p-8 { padding: 2rem; }
            .lg\:flex-row { flex-direction: row; }
        }
    </style>
    </head>
    <body class="flex flex-col items-center justify-center min-h-screen p-6">
        <div class="hero-section max-w-3xl">
            <div class="collectibles-badge">✦ Premium Collectibles ✦</div>
            
            
                <p>  Discover rare collectibles, vintage treasures, and exclusive memorabilia here in</p>
            <h1 class="mb-4 text-center text-5xl md:text-6xl font-extrabold drop-shadow-lg">
                {{ config('app.name', 'Retro Vault') }}
             
            </h1>
            
            <p class="text-center text-lg md:text-xl max-w-2xl mx-auto mb-8 text-gray-300">
                
            </p>
            <p>
            
            <div class="text-center">
                <a href="{{ route('shop.index') }}" class="premium-button">
                    Explore Collectibles
                </a>
            </div>
        </div>

        <div class="mt-12">
            @if (Route::has('login'))
                <nav class="flex flex-col md:flex-row items-center justify-center gap-4 nav-links">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-center">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-center">
                            Sign In
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-center">
                                Create Account
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </body>
</html>
