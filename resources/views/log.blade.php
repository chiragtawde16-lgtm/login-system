<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #e68663; padding: 30px;">

    <div class="container mt-5" style="background-color: #e68663; padding: 5px;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="rounded-shadow-lg p-4" style="background-color: #6924e8; padding: 20px; border-radius: 10px;">
                    <div style="background-color: white; padding: 10px;">

                        <h5 id="loginTitle" class="card-title text-center font-calibri" style="color: #f85e26;">
                            Login
                        </h5>

                        <form action="/log" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       placeholder="Enter your email"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password"
                                       class="form-control"
                                       id="password"
                                       name="password"
                                       placeholder="Enter your password"
                                       required>
                            </div>

                            <button type="submit" id="loginBtn" class="btn btn-primary">
                                LOGIN
                            </button>

                            <a href="/setup" class="btn btn-link">
                                Don't have an account? Sign Up
                            </a>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- jQuery Code -->
    <script>
        $(document).ready(function () {

            alert("jQuery Loaded Successfully!");

            $("#loginTitle").click(function () {
                alert("Login Title Clicked!");
            });

            $("#loginBtn").click(function () {
                alert("Login Button Clicked!");
            });

        });
    </script>

</body>