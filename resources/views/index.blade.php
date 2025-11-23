<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSJ Developer Community - Auth</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('css/login.css') }}" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        @keyframes fadeOutLeft {
            to {
                opacity: 0;
                transform: translateX(-100px) scale(0.95);
            }
        }

        @keyframes fadeOutRight {
            to {
                opacity: 0;
                transform: translateX(100px) scale(0.95);
            }
        }

        .toast-container {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1055;
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <!-- Login Form -->
        <div id="loginForm" class="auth-container">
            <div class="auth-left">
                <div class="left-content">
                    <div class="brand-logo">MSJ</div>
                    <h1>Welcome Back!</h1>
                    <p>Join thousands of developers building amazing projects with MSJ Community</p>

                    <div class="features">
                        <div class="feature-item">
                            <div class="feature-icon">🚀</div>
                            <div class="feature-text">
                                <h3>Fast Development</h3>
                                <p>Build faster with our tools</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">🤝</div>
                            <div class="feature-text">
                                <h3>Active Community</h3>
                                <p>Connect with developers worldwide</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">📚</div>
                            <div class="feature-text">
                                <h3>Learning Resources</h3>
                                <p>Access tutorials and documentation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="auth-right">
                <div class="form-header">
                    <h2>Sign In</h2>
                    <p>Enter your credentials to access your account</p>
                </div>

                <form id="loginSubmitForm">
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="loginEmail" placeholder="developer@msj.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="loginPassword" placeholder="Enter your password" required>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me for 30 days</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary" id="loginSubmitBtn" data-label="Login">Sign In to Your Account</button>
                    </div>
                </form>
                <div class="switch-link">
                    Don't have an account? <a href="#" onclick="switchToSignup(); return false;">Create Account</a>
                </div>
            </div>
        </div>

        <!-- Signup Form -->
        <div id="signupForm" class="auth-container hidden">
            <div class="auth-left">
                <div class="left-content">
                    <div class="brand-logo">MSJ</div>
                    <h1>Join MSJ Today!</h1>
                    <p>Start your journey with the most innovative developer community</p>

                    <div class="features">
                        <div class="feature-item">
                            <div class="feature-icon">✨</div>
                            <div class="feature-text">
                                <h3>Free Forever</h3>
                                <p>No credit card required</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">🔒</div>
                            <div class="feature-text">
                                <h3>Secure & Private</h3>
                                <p>Your data is protected</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">⚡</div>
                            <div class="feature-text">
                                <h3>Instant Access</h3>
                                <p>Get started in seconds</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="auth-right">
                <div class="form-header">
                    <h2>Create Account</h2>
                    <p>Join our community and start building today</p>
                </div>

                <form id="registerForm">
                    <div class="mb-3">
                        <label for="signupName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="signupName" placeholder="John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label for="signupEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="signupEmail" placeholder="developer@msj.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="signuproles" class="form-label">Roles</label>
                        <select name="role" id="signuproles" class="form-control">
                            @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="signupPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="signupPassword" placeholder="Create a strong password" required>
                        <span id="passwordError" style="color:red;"></span>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" placeholder="Re-enter your password" required>
                        <span id="confirmPasswordError" style="color:red;"></span>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                        <label class="form-check-label" for="agreeTerms">I agree to the Terms & Conditions</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary" id="registerSubmitBtn" data-label="Signup">Create Your Account</button>
                    </div>
                </form>
                <div class="switch-link">
                    Already have an account? <a href="#" onclick="switchToLogin(); return false;">Sign In</a>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="toastContainer"></div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="{{url('js/BaseScript.js')}}"></script>
    <script>
        const base_url = "{{ url('/') }}";
        const Csrf = $('meta[name="csrf-token"]').attr('content');

        $(document).ready(function() {

            $('#loginSubmitForm').submit(function(e) {
                e.preventDefault();
                const button = "#loginSubmitBtn";
                setLoading(button, true);

                const email = $('#loginEmail').val().trim();
                const password = $('#loginPassword').val();

                AjaxCall(base_url, '/webuser/login', {
                    username: email,
                    password: password,
                    _token: Csrf
                }, 'POST', (err, res) => {
                    setLoading(button, false);
                    if (err) showToast(err, 'danger');
                    else showToast('Login successful', 'success', loginlocation);
                });
            });

            function loginlocation() {
                window.location.href = '/dashboard';
            }

            $('#registerForm').submit(function(e) {
                e.preventDefault();
                const button = "#registerSubmitBtn";
                setLoading(button, true);

                const name = $('#signupName').val().trim();
                const email = $('#signupEmail').val().trim();
                const password = $('#signupPassword').val();
                const confirmPassword = $('#confirmPassword').val();
                const roleId = $('#signuproles').val();

                if (!name || !email || !password || !roleId) {
                    setLoading(button, false);
                    showToast('Please fill all required fields', 'warning');
                    return;
                }
                if (password !== confirmPassword) {
                    setLoading(button, false);
                    showToast('Passwords do not match', 'warning');
                    return;
                }
                const postData = {
                    name,
                    email,
                    password,
                    role_id: roleId,
                    _token: Csrf
                };

                AjaxCall(base_url, '/webuser/register', postData, 'POST', (error, res) => {
                    setLoading(button, false);
                    if (error) showToast(error, 'info');
                    else showToast(res.message, 'success', switchToLogin);
                    $("#registerForm")[0].reset();
                });
            });

        });

        $("#signupPassword").on("input", function() {
            let value = $(this).val();
            let pattern = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{6,}$/;
            if (!pattern.test(value)) $("#passwordError").text("Password must contain uppercase, lowercase, number, and minimum 6 characters.");
            else $("#passwordError").text("");
        });


        $("#confirmPassword").on("input", function() {
            let signupPassword = $("#signupPassword").val();
            let value = $(this).val();
            if (signupPassword !== value) $("#confirmPasswordError").text("Passwords do not match.");
            else $("#confirmPasswordError").text("");
        });

        function switchToSignup() {
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            loginForm.style.animation = 'fadeOutLeft 0.5s ease-in forwards';
            setTimeout(() => {
                loginForm.classList.add('hidden');
                signupForm.classList.remove('hidden');
                signupForm.style.animation = 'scaleIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            }, 500);
        }

        function switchToLogin() {
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            signupForm.style.animation = 'fadeOutRight 0.5s ease-in forwards';
            setTimeout(() => {
                signupForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                loginForm.style.animation = 'scaleIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            }, 500);
        }
    </script>
</body>

</html>