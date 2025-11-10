<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            /* ← ini yang dorong footer ke bawah */
        }

        footer {
            background-color: #111827;
            color: #d1d5db;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/">EduFun</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}" href="/">Home</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('category*') ? 'active fw-bold' : '' }}"
                            href="#" role="button" data-bs-toggle="dropdown">
                            Category
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/category/1">Interactive Multimedia</a></li>
                            <li><a class="dropdown-item" href="/category/2">Software Engineering</a></li>
                        </ul>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('writers*') || request()->is('writer*') ? 'active fw-bold' : '' }}"
                            href="/writers">Writers</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('about') ? 'active fw-bold' : '' }}" href="/about">About
                            Us</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="text-center text-secondary mt-4 py-3 bg-dark text-light">
        © EduFun {{ date('Y') }} | Web Programming
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
