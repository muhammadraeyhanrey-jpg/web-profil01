<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Contact</title>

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

<body class="d-flex flex-column min-vh-100">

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
        <section class="py-5">
            <div class="container px-5">
                <div class="bg-light rounded-4 py-5 px-4 px-md-5">
                    <div class="text-center mb-5">
                        <div class="feature bg-primary text-white rounded-3 mb-3">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <h1 class="fw-bolder">Get in touch</h1>
                        <p class="lead text-muted">Let's work together!</p>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-xl-6">

                            <!-- FORM -->
                            <form method="POST" action="{{ route('send.wa') }}">
                                @csrf

                                <div class="form-floating mb-3">
                                    <input class="form-control" name="name" type="text" required>
                                    <label>Full name</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input class="form-control" name="email" type="email" required>
                                    <label>Email address</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input class="form-control" name="phone" type="text" required>
                                    <label>Phone number</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <textarea class="form-control" name="message" style="height: 10rem" required></textarea>
                                    <label>Message</label>
                                </div>

                                <div class="d-grid">
                                    <button class="btn btn-primary btn-lg" type="submit">
                                        Kirim ke WhatsApp
                                    </button>
                                </div>
                            </form>


                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white py-4 mt-auto text-center">
        <small>© {{ date('Y') }} MyProfile</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>

</html>
