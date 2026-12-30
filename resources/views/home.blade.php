
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">



    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-md-6 col-lg-5">

                <div class="card shadow border-0">
                    <div class="card-body p-4">

                        <h3 class="text-center mb-4">Create Account</h3>

                        <form action="/register" method="POST">
                            @csrf
                            <!-- Full Name -->
                            <div class="mb-3">
                                <label  for="name" class="form-label">Full Name</label>
                                <input name="name" type="text" class="form-control" id="name" placeholder="Enter your full name">
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input name="email" type="email" class="form-control" id="email" placeholder="Enter your email">
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input name="password" type="password" class="form-control" id="password" placeholder="Create a password">
                            </div>

                            <!-- Register Button -->
                            <button type="submit" class="btn btn-primary w-100">
                                Register
                            </button>

                        </form>

                        <p class="text-center mt-3 mb-0">
                            Already have an account? <a href="{{ url('/loginPage')}}">Login</a>
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>
    


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
