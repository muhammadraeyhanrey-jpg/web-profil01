<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Resume</title>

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

        <!-- CONTENT -->
        <div class="container px-5 my-5">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bolder mb-0">
                    <span class="text-primary">Resume</span>
                </h1>
            </div>

            <div class="row gx-5 justify-content-center">
                <div class="col-lg-11 col-xl-9 col-xxl-8">

                    <!-- EXPERIENCE -->
                    <section class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="text-primary fw-bolder mb-0">Experience</h2>
                            <a class="btn btn-primary px-4 py-3"
                                href="https://www.tiktok.com/@jhonsitorus17/video/7563483070280584469?is_from_webapp=1&sender_device=pc"
                                target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-download me-2"></i> Download Resume
                            </a>

                        </div>

                        <!-- CARD -->
                        <div class="card shadow border-0 rounded-4 mb-4">
                            <div class="card-body p-5">
                                <div class="row align-items-center gx-5">
                                    <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0">
                                        <div class="bg-light p-4 rounded-4">
                                            <div class="text-primary fw-bolder mb-2">2019 – Present</div>
                                            <div class="fw-bolder">Web Developer</div>
                                            <div class="text-muted small">Stark Industries</div>
                                            <div class="text-muted small">BOGOR, USA</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow border-0 rounded-4">
                            <div class="card-body p-5">
                                <div class="row align-items-center gx-5">
                                    <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0">
                                        <div class="bg-light p-4 rounded-4">
                                            <div class="text-primary fw-bolder mb-2">2025 – 2026</div>
                                            <div class="fw-bolder">SEM Specialist</div>
                                            <div class="text-muted small">Wayne Enterprises</div>
                                            <div class="text-muted small">Gotham City</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- EDUCATION -->
                    <section class="mb-5">
                        <h2 class="text-secondary fw-bolder mb-4">Education</h2>

                        <div class="card shadow border-0 rounded-4 mb-4">
                            <div class="card-body p-5">
                                <div class="row align-items-center gx-5">
                                    <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0">
                                        <div class="bg-light p-4 rounded-4">
                                            <div class="text-secondary fw-bolder mb-2">2025 – 2026</div>
                                            <div class="fw-bolder">Universitas Djuanda</div>
                                            <div class="text-muted small">Junior – Web Development</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- SKILLS -->
                    <section>
                        <div class="card shadow border-0 rounded-4">
                            <div class="card-body p-5">

                                <h3 class="fw-bolder mb-4">
                                    <i class="bi bi-tools text-primary me-2"></i> Professional Skills
                                </h3>

                                <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
                                    <div class="col">
                                        <div class="bg-light p-3 rounded-4">Web Development</div>
                                    </div>
                                    <div class="col">
                                        <div class="bg-light p-3 rounded-4">UI/UX Design</div>
                                    </div>
                                    <div class="col">
                                        <div class="bg-light p-3 rounded-4">SEO</div>
                                    </div>
                                </div>

                                <h3 class="fw-bolder mb-4">
                                    <i class="bi bi-code-slash text-primary me-2"></i> Languages
                                </h3>

                                <div class="row row-cols-1 row-cols-md-3 g-3">
                                    <div class="col">
                                        <div class="bg-light p-3 rounded-4">HTML</div>
                                    </div>
                                    <div class="col">
                                        <div class="bg-light p-3 rounded-4">CSS</div>
                                    </div>
                                    <div class="col">
                                        <div class="bg-light p-3 rounded-4">JavaScript</div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white py-4 mt-auto text-center">
        <small>© {{ date('Y') }} MyProfile</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>

</html>
