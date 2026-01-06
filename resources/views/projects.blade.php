<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Projects</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/favicon.ico') }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    <main class="flex-shrink-0">

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
            <div class="container px-5">
                <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">MyProfile</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="nav">
                    <ul class="navbar-nav ms-auto fw-bold align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('resume') }}">Resume</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('projects') }}">Projects</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('contact') }}">Contact</a>
                        </li>

                        {{-- LOGOUT --}}
                        <li class="nav-item ms-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm fw-bold">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>

                </div>
            </div>
        </nav>

        <!-- PROJECTS -->
        <section class="py-5">
            <div class="container px-5 mb-5">

                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder">
                        <span class="text-primary">Projects</span>
                    </h1>
                </div>

                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">

                        <!-- PROJECT 1 -->
                        <div class="card overflow-hidden shadow rounded-4 border-0 mb-5">
                            <div class="card-body p-0">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-7 p-5">
                                        <h2 class="fw-bolder">Personal Profile</h2>
                                        <p>
                                            Website profil personal berfungsi untuk menampilkan identitas, keahlian, dan
                                            portofolio secara profesional agar mudah dikenal dan dihubungi.
                                        </p>
                                    </div>
                                    <div class="col-md-5 text-center">
                                        <img class="img-fluid" src="{{ asset('assets/sc.png') }}" alt="Project 1">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PROJECT 2 -->
                        {{-- <div class="card overflow-hidden shadow rounded-4 border-0">
                    <div class="card-body p-0">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-7 p-5">
                                <h2 class="fw-bolder">Project Name 2</h2>
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Explicabo commodi quo itaque!
                                </p>
                            </div>
                            <div class="col-md-5 text-center">
                                <img class="img-fluid" src="https://dummyimage.com/300x400/343a40/6c757d" alt="Project 2">
                            </div>
                        </div>
                    </div>
                </div> --}}

                    </div>
                </div>

            </div>
        </section>

        <!-- CTA -->
        <section class="py-5 bg-primary text-white">
            <div class="container px-5 my-5 text-center">
                <h2 class="display-6 fw-bolder mb-4">Let's build something together</h2>
                <a class="btn btn-outline-light btn-lg px-5" href="{{ route('contact') }}">
                    Contact Me
                </a>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white py-4 mt-auto text-center">
        <small>© {{ date('Y') }} MyProfile</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}">
        < /cript> < /
        body > <
            /html>
