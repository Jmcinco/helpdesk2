<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Tool</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        h1 { color: #333; }
        .warning { background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .section { margin-bottom: 30px; padding: 20px; background: #f9f9f9; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="email"], input[type="text"], input[type="password"] { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;
        }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .message { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .message.success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .message.error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #007bff; color: white; }
        .status-set { color: green; font-weight: bold; }
        .status-null { color: red; font-weight: bold; }
        .status-empty { color: orange; font-weight: bold; }
        .btn-secondary { background: #6c757d; margin-left: 10px; }
        .btn-secondary:hover { background: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Password Reset Tool</h1>
        
        <div class="warning">
            <strong>⚠️ WARNING:</strong> This is a development/debugging tool. DELETE the DebugController after use for security!
        </div>

        <div style="background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <strong>📋 Quick Steps to Fix Login:</strong>
            <ol style="margin: 10px 0 0 0; padding-left: 20px;">
                <li>In <strong>Section 1</strong>: Enter your email and a new password → Click "Set Password"</li>
                <li>In <strong>Section 2</strong>: Click "Copy from Above" → Click "Test Password"</li>
                <li>If you see ✅ "Password is CORRECT", go to the login page and use those credentials!</li>
            </ol>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="message <?= $messageType ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>
        
        <div class="section">
            <h2>1. Set New Password</h2>
            <form method="POST" id="setPasswordForm">
                <input type="hidden" name="action" value="set_password">
                <div class="form-group">
                    <label>Email Address:</label>
                    <input type="email" name="email" id="setEmail" required placeholder="user@example.com">
                </div>
                <div class="form-group">
                    <label>New Password:</label>
                    <input type="text" name="new_password" id="setPassword" required placeholder="Enter new password">
                </div>
                <button type="submit">Set Password</button>
            </form>
        </div>
        
        <div class="section">
            <h2>2. Test Password</h2>
            <form method="POST" id="testPasswordForm">
                <input type="hidden" name="action" value="test_password">
                <div class="form-group">
                    <label>Email Address:</label>
                    <input type="email" name="test_email" id="testEmail" required placeholder="user@example.com">
                </div>
                <div class="form-group">
                    <label>Password to Test:</label>
                    <input type="text" name="test_password" id="testPassword" required placeholder="Enter password to test">
                </div>
                <button type="submit">Test Password</button>
                <button type="button" class="btn-secondary" onclick="copyFromSetPassword()">Copy from Above</button>
            </form>
        </div>
        
        <div class="section">
            <h2>3. All Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Password Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['user_id'] ?></td>
                            <td><?= htmlspecialchars($user['firstName'] . ' ' . $user['lastName']) ?></td>
                            <td><?= htmlspecialchars($user['emailAddress']) ?></td>
                            <td><?= htmlspecialchars($user['role']) ?></td>
                            <td class="status-<?= strtolower($user['password_status']) ?>">
                                <?= $user['password_status'] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>4. Quick Actions</h2>
            <a href="<?= base_url('debug/checkLogs') ?>" target="_blank">
                <button type="button">View Login Logs</button>
            </a>
            <a href="<?= base_url('auth/login') ?>">
                <button type="button" class="btn-secondary">Go to Login Page</button>
            </a>
        </div>

        <div style="margin-top: 30px; padding: 15px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px;">
            <strong>🗑️ After Debugging:</strong> Delete <code>app/Controllers/DebugController.php</code> and <code>app/Views/Debug/</code> folder for security!
        </div>
    </div>

    <script>
        function copyFromSetPassword() {
            const email = document.getElementById('setEmail').value;
            const password = document.getElementById('setPassword').value;

            if (!email || !password) {
                alert('Please set a password first using the form above!');
                return;
            }

            document.getElementById('testEmail').value = email;
            document.getElementById('testPassword').value = password;

            alert('Email and password copied! Now click "Test Password" to verify.');
        }
    </script>
</body>
</html>

