<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Personal Profile</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/favicon.ico') }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/profile-modal.css') }}">

</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
        <div class="container px-5">
            <a href="#" class="fw-bold text-decoration-none" data-bs-toggle="modal"
                data-bs-target="#profileModal">
                MyProfile
            </a>

            <!-- PROFILE MODAL -->
            <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content profile-modal border-0 rounded-4 shadow-lg">

                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold">My Profile</h5>

                            <!-- Dark Mode Toggle -->
                            <button class="btn btn-sm btn-outline-secondary" id="toggleDark">
                                🌙
                            </button>
                        </div>

                        <div class="modal-body text-center p-4">
                            <!-- Foto -->
                            <div class="profile-img-wrapper mb-3">
                                <img src="{{ asset('assets/profile.png') }}" class="profile-img" alt="Profile">
                            </div>

                            <!-- Nama -->
                            <h4 class="fw-bold mb-1">Muhamad raeyhan</h4>
                            <p class="text-muted small mb-3">
                                Web Developer • nim I.2510680
                            </p>

                            <!-- Bio -->
                            <p class="profile-bio">
                                Fokus membangun website modern, clean, dan profesional.
                            </p>

                            <!-- Info -->
                            <div class="profile-info text-start mt-4">
                                <p>
                                    <i class="bi bi-envelope-fill me-2"></i>
                                  muhammadraeyhanrey@gmail.com
                                </p>
                                <p>
                                    <i class="bi bi-whatsapp me-2"></i>
                                    0896-5252-9063
                                </p>
                            </div>

                            <!-- Action -->
                            <div class="d-flex justify-content-center gap-2 mt-4">
                                <a href="https://wa.me/6289652529063" target="_blank" class="btn btn-success px-4">
                                    <i class="bi bi-whatsapp me-1"></i> Chat
                                </a>

                                <button class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>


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

    <main class="flex-fill">

        <header class="py-5">
            <div class="container px-5">
                <div class="row align-items-center">

                    <div class="col-lg-6 text-center text-lg-start">
                        <span class="badge bg-primary mb-3">Web Developer</span>
                        <h1 class="display-4 fw-bold">Bangun kehadiran online Anda</h1>
                        <p class="lead text-muted">
                            Saya membantu individu & merek membangun situs web modern.
                        </p>
                        <a class="btn btn-primary btn-lg me-2" href="{{ route('resume') }}">Resume</a>
                        <a class="btn btn-outline-dark btn-lg" href="{{ route('projects') }}">Projects</a>
                    </div>

                    <div class="col-lg-6 text-center mt-5 mt-lg-0">
                        <img src="{{ asset('assets/profile.png') }}" class="img-fluid rounded" alt="Profile">
                    </div>

                </div>
            </div>
        </header>

        <section class="bg-light py-5">
            <div class="container px-5 text-center">
                <h2 class="fw-bold">About Me</h2>
                <p class="text-muted">
                    Saya adalah web developer yang fokus membuat website clean & profesional.
                </p>

                <div class="fs-3">
                    <i class="bi bi-twitter mx-2"></i>
                    <i class="bi bi-linkedin mx-2"></i>
                    <i class="bi bi-github mx-2"></i>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-white py-4 text-center">
        <small>© {{ date('Y') }} MyProfile</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script>
    document.getElementById('toggleDark').addEventListener('click', function () {
        document
            .querySelector('.profile-modal')
            .classList.toggle('dark');
    });
</script>
</body>

</html>
