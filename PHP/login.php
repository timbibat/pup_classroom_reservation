<?php
require_once 'auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'login';

// Handle login
if ($_POST && (!isset($_POST['action']) || $_POST['action'] === 'login')) {
    if (login($_POST['username'], $_POST['password'])) {
        // Check if user is admin and redirect appropriately
        if (isAdmin()) {
            header('Location: admin.php');
        } else {
            header('Location: index.php');
        }
        exit;
    } else {
        $error = 'Invalid username or password';
        $activeTab = 'login';
    }
}

// Handle registration result
if (isset($_SESSION['registration_result'])) {
    $result = $_SESSION['registration_result'];
    if ($result['success']) {
        $success = $result['message'];
        $activeTab = 'login'; // Switch to login tab on successful registration
    } else {
        $error = $result['message'];
        $activeTab = 'register'; // Stay on register tab on error
    }
    unset($_SESSION['registration_result']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PUP Classroom Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/home.css">
    <style>
        .tab-content {
            min-height: 400px;
        }

        /* Tab Link Default */
        .nav-tabs .nav-link {
            color: #800000;
            /* Maroon text */
            border: 1px solid transparent;
            transition: 0.3s;
        }

        /* Tab Link on Hover */
        .nav-tabs .nav-link:hover {
            color: #a52a2a;
        }

        /* Tab Link Active */
        .nav-tabs .nav-link.active {
            background-color: #800000;
            color: white;
            border-color: #800000;
        }

        /* Floating Label Slight Transparency */
        .form-floating>label {
            opacity: 0.65;
        }

        /* Optional: Adjust focus border color */
        .form-control:focus {
            border-color: #800000;
            box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
        }

        /* Demo accounts or info box */
        .demo-accounts {
            background-color: #f8f9fa;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-top: 1rem;
        }

        /* Optional: Style primary and success buttons with maroon */
        .btn-primary {
            background-color: #800000;
            border-color: #800000;
        }

        .btn-primary:hover {
            background-color: #a52a2a;
            border-color: #a52a2a;
        }

        .btn-success {
            background-color: #6d1c1c;
            border-color: #6d1c1c;
        }

        .btn-success:hover {
            background-color: #801b1b;
            border-color: #801b1b;
        }
    </style>

</head>

<body class="bg-light">
    <div class="container text-center">
        <img src="https://www.pup.edu.ph/about/images/PUPLogo.png" class="img-fluid" alt="Responsive image">
    </div>
    <p style="background-image: url('https://www.pup.edu.ph/about/images/pylon2022.jpg')"></p>
    <p class="head1">POLYTECHNIC UNIVERSITY OF THE PHILIPPINES</p>
    <p class="head2">The Country’s 1st PolytechnicU</p>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-6">
                <div class="form-container mt-4 shadow">
                    <div class="text-center mb-3">
                        <h4 class="text-primary fw-bold mb-1" style="color: maroon !important;">ISKEDMO</h4>
                        <p class="text-muted mb-0">Access Your Account</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle"></i>
                        <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Tabs -->
                    <!-- Navigation Tabs -->
                    <ul class="nav nav-tabs mb-4 justify-content-center" id="authTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $activeTab === 'login' ? 'active' : '' ?>" id="login-tab"
                                data-bs-toggle="tab" data-bs-target="#login-pane" type="button" role="tab">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $activeTab === 'register' ? 'active' : '' ?>" id="register-tab"
                                data-bs-toggle="tab" data-bs-target="#register-pane" type="button" role="tab">
                                <i class="bi bi-person-plus me-2"></i>Register
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="authTabsContent" style="min-height: auto;">
                        <!-- Login Pane -->
                        <div class="tab-pane fade <?= $activeTab === 'login' ? 'show active' : '' ?>" id="login-pane"
                            role="tabpanel">
                            <form method="POST" action="login.php">
                                <input type="hidden" name="action" value="login">

                                <div class="mb-3">
                                    <label for="loginUsername" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="loginUsername" name="username"
                                        placeholder="Enter your username" required>
                                </div>

                                <div class="mb-4">
                                    <label for="loginPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="loginPassword" name="password"
                                        placeholder="Enter your password" required>
                                </div>

                                <div class="d-grid d-flex justify-content-center">
                                    <button type="submit" class="btn btn-primary rounded-5 w-75">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Login to System
                                    </button>
                                </div>

                            </form>
                        </div>
                        <!-- Register Pane -->
                        <div class="tab-pane fade <?= $activeTab === 'register' ? 'show active' : '' ?>"
                            id="register-pane" role="tabpanel">
                            <form method="POST" action="register.php">
                                <input type="hidden" name="action" value="register">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="registerUsername" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="registerUsername" name="username"
                                            placeholder="Username" required pattern="[a-zA-Z0-9_]+"
                                            title="Username can only contain letters, numbers, and underscores">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="registerEmail" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="registerEmail" name="email"
                                            placeholder="Email" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="registerFullName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="registerFullName" name="full_name"
                                        placeholder="Your full name" required>
                                </div>

                                <div class="mb-3">
                                    <label for="registerPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="registerPassword" name="password"
                                        placeholder="Create password" required minlength="6"
                                        title="Password must be at least 6 characters">
                                </div>

                                <div class="mb-4">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirmPassword"
                                        placeholder="Re-enter password" required>
                                </div>

                                <div class="d-grid d-flex justify-content-center">
                                    <button type="submit" class="btn btn-success rounded-5 w-75">
                                        <i class="bi bi-person-plus me-2"></i>Create Account
                                    </button>
                                </div>
                            </form>

                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="bi bi-shield-check me-1"></i>
                                    All new accounts are created as regular users. Admin privileges are assigned
                                    separately.
                                </small>
                            </div>
                        </div>
                    </div> <!-- End tab-content -->
                </div>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password confirmation validation
        document.getElementById('confirmPassword').addEventListener('input', function () {
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = this.value;

            if (password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });

        // Clear form validation on tab switch
        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function () {
                // Clear any validation states when switching tabs
                document.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
            });
        });

        // Enhanced form validation
        document.querySelector('#register-pane form').addEventListener('submit', function (e) {
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                document.getElementById('confirmPassword').classList.add('is-invalid');

                // Show error message
                let errorDiv = document.querySelector('.password-error');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'alert alert-danger password-error mt-2';
                    errorDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Passwords do not match!';
                    document.getElementById('confirmPassword').parentNode.appendChild(errorDiv);
                }
            }
        });
    </script>
</body>

</html>