<?= $this->extend('Layouts/Login-Layout') ?>
<?= $this->section('content') ?>
    <div class="login-wrapper">
        <div class="left-panel">
            <div class="logo-box">ICT</div>
            <h1>ICT Service Desk</h1>
            <p>
                Welcome to the Management Information Systems Division (MISD) ICT Service Desk, 
                your centralized platform for technical support, issue reporting, and IT service requests.
            </p>

        </div>

        <div class="right-panel">
            <div class="login-card">
                <h2>Sign in</h2>
                <p class="subtitle">
                    Sign in to access the ICT Service Desk.
                </p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-error">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('message')): ?>
                    <div class="alert alert-success">
                        <?= esc(session()->getFlashdata('message')) ?>
                    </div>
                <?php endif; ?>

                <!-- Email/Password Login Form -->
                <form action="<?= base_url('auth/login') ?>" method="POST" class="login-form" id="loginForm">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="Enter your email address"
                            required
                            autocomplete="email"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >
                    </div>

                    <button type="submit" class="login-btn">
                        <i class='bx bx-log-in'></i>
                        Sign in
                    </button>
                </form>

                <!-- Divider -->
                <div class="divider">
                    <span>OR</span>
                </div>

                <!-- Google Sign-in -->
                <a href="<?= base_url('auth/googleLogin') ?>" class="google-btn">
                    <svg class="google-icon" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.72 1.22 9.22 3.6l6.85-6.85C35.91 2.38 30.33 0 24 0 14.64 0 6.56 5.38 2.56 13.22l7.98 6.19C12.46 13.11 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.5 24.5c0-1.64-.14-2.82-.44-4.05H24v8.06h12.94c-.26 2-.84 3.47-2.12 4.77l7.3 5.65C44.96 35.28 46.5 30.45 46.5 24.5z"/>
                        <path fill="#FBBC05" d="M10.54 28.59A14.5 14.5 0 0 1 9.76 24c0-1.6.28-3.15.78-4.59l-7.98-6.19A23.94 23.94 0 0 0 0 24c0 3.87.93 7.53 2.56 10.78l7.98-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.91-2.13 15.88-5.81l-7.3-5.65c-2.03 1.37-4.62 2.18-8.58 2.18-6.26 0-11.54-3.61-13.46-8.91l-7.98 6.19C6.56 42.62 14.64 48 24 48z"/>
                    </svg>
                    Sign in with Google
                </a>

                <div class="helper-text">
                    Only pre-authorized accounts in the ICT Service Desk user database can access this system.
                </div>

                <div class="footer-note">
                    &copy; <?= date('Y') ?> Management Information Systems Division. <br>All rights Reserved.
                </div>
            </div>
        </div>
    </div>

    <script>
        // Debug form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            console.log('Form submitting...');
            console.log('Email:', email);
            console.log('Password length:', password.length);

            // Don't prevent default - let form submit normally
        });
    </script>

<?= $this->endSection() ?>
