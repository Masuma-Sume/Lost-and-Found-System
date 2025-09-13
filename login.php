<?php
$title = 'Login - BRAC University Lost & Found';
ob_start();
?>

<style>
    .login-container {
        display: flex;
        min-height: 100vh;
        font-family: "Times New Roman", Times, serif;
    }
    
    .image-section {
        flex: 1;
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .image-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="%23ffffff" opacity="0.05"/><circle cx="10" cy="50" r="0.5" fill="%23ffffff" opacity="0.05"/><circle cx="90" cy="30" r="0.5" fill="%23ffffff" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    }
    
    .image-content {
        text-align: center;
        color: #0066cc;
        z-index: 1;
        position: relative;
    }
    
    .image-content h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        font-weight: bold;
    }
    
    .image-content h2 {
        font-size: 1.5rem;
        margin-bottom: 2rem;
        color: #333;
    }
    
    .image-content .icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #009688;
    }
    
    .login-section {
        width: 400px;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: white;
    }
    
    .login-box {
        background-color: #e6f2ff;
        padding: 30px;
        border-radius: 8px;
    }
    
    .login-box h3 {
        color: #0066cc;
        margin-top: 0;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .input-group {
        margin-bottom: 20px;
    }
    
    .input-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }
    
    .input-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        font-size: 16px;
    }
    
    .role-selection {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .role-selection label {
        font-weight: normal;
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }
    
    .btn-login {
        width: 100%;
        padding: 12px;
        background-color: #0066cc;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
    }
    
    .btn-login:hover {
        background-color: #0052a3;
    }
    
    .links {
        margin-top: 20px;
        text-align: center;
    }
    
    .links a {
        color: #0066cc;
        text-decoration: none;
        margin: 0 10px;
    }
    
    .links a:hover {
        text-decoration: underline;
    }
    
    .error {
        color: red;
        margin-bottom: 15px;
        text-align: center;
        background-color: #ffebee;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #ffcdd2;
    }
    
    @media (max-width: 768px) {
        .login-container {
            flex-direction: column;
        }
        .image-section {
            display: none;
        }
        .login-section {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="login-container">
    <div class="image-section">
        <div class="image-content">
            <div class="icon">🎓</div>
            <h1>BRAC UNIVERSITY</h1>
            <h2>Lost & Found System</h2>
            <p style="font-size: 1.1rem; color: #666; max-width: 300px; margin: 0 auto;">
                Find your lost items or help others find theirs. Making campus life easier, one found item at a time!
            </p>
        </div>
    </div>
    
    <div class="login-section">
        <div class="login-box">
            <h3>Login</h3>
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="/login">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required 
                           placeholder="username@bracu.ac.bd"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="role-selection">
                    <label>Login as</label>
                    <label>
                        <input type="radio" name="role_hint" value="user" checked>
                        User
                    </label>
                    <label>
                        <input type="radio" name="role_hint" value="admin">
                        Admin
                    </label>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-login">Login</button>
            </form>
            
            <div class="links">
                <a href="/register">Register</a>
                <span>|</span>
                <a href="/admin/login">Admin Login</a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
// Don't use layout for login page as it has its own full-screen design
echo $content;
?>
