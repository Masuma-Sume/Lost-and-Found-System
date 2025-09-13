<?php
$title = 'Register - BRAC University Lost & Found';
ob_start();
?>

<div class="card" style="max-width: 500px; margin: 2rem auto;">
    <h2 style="text-align: center; margin-bottom: 1.5rem; color: #009688;">
        <i class="fas fa-user-plus"></i> Create Account
    </h2>
    
    <form method="POST" action="/register">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required 
                   placeholder="Enter your full name"
                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required 
                   placeholder="your.email@bracu.ac.bd"
                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            <small style="color: #666;">Must be a valid BRAC University email</small>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required 
                   placeholder="Enter password (min 6 characters)">
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required 
                   placeholder="Confirm your password">
        </div>
        
        <div class="form-group">
            <label for="contact_no">Contact Number</label>
            <input type="tel" id="contact_no" name="contact_no" 
                   placeholder="Enter your contact number"
                   value="<?php echo htmlspecialchars($_POST['contact_no'] ?? ''); ?>">
        </div>
        
        <button type="submit" class="btn" style="width: 100%; margin-bottom: 1rem;">
            <i class="fas fa-user-plus"></i> Create Account
        </button>
    </form>
    
    <div style="text-align: center;">
        <p>Already have an account? <a href="/login" style="color: #009688;">Login here</a></p>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>
