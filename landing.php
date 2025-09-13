<?php
$title = 'Welcome - BRAC University Lost & Found';
ob_start();
?>

<div class="hero" style="background: linear-gradient(135deg, #009688, #004d40); color: white; padding: 4rem 0; margin: -2rem 0 3rem 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">
            <i class="fas fa-search"></i> BRAC University Lost & Found
        </h1>
        <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.9;">
            Find your lost items or help others find theirs. Making campus life easier, one found item at a time!
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2rem;">
            <a href="/login" class="btn" style="background-color: #4caf50; padding: 1rem 2rem; font-size: 1.1rem;">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="/register" class="btn" style="background-color: #ff5722; padding: 1rem 2rem; font-size: 1.1rem;">
                <i class="fas fa-user-plus"></i> Register
            </a>
        </div>
    </div>
</div>

<div class="container">
    <div class="grid" style="margin-bottom: 3rem;">
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; color: #009688; margin-bottom: 1rem;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 style="margin-bottom: 1rem;">Lost Something?</h3>
            <p style="color: #666; margin-bottom: 1.5rem;">
                Report your lost items and get notified when someone finds them. 
                Our community will help you locate your belongings.
            </p>
            <a href="/login" class="btn">Report Lost Item</a>
        </div>
        
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; color: #009688; margin-bottom: 1rem;">
                <i class="fas fa-hand-holding"></i>
            </div>
            <h3 style="margin-bottom: 1rem;">Found Something?</h3>
            <p style="color: #666; margin-bottom: 1.5rem;">
                Found someone's lost item? Report it here and help reunite 
                the owner with their belongings.
            </p>
            <a href="/login" class="btn">Report Found Item</a>
        </div>
        
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; color: #009688; margin-bottom: 1rem;">
                <i class="fas fa-search"></i>
            </div>
            <h3 style="margin-bottom: 1rem;">Search Items</h3>
            <p style="color: #666; margin-bottom: 1.5rem;">
                Browse through all reported items to find what you're looking for. 
                Use our advanced search filters for better results.
            </p>
            <a href="/login" class="btn">Browse Items</a>
        </div>
    </div>
    
    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f8f9fa, #e9ecef);">
        <h2 style="color: #009688; margin-bottom: 1rem;">
            <i class="fas fa-graduation-cap"></i> For BRAC University Students & Staff
        </h2>
        <p style="font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
            This system is exclusively for BRAC University students and staff. 
            Use your official BRAC University email address to register and access all features.
        </p>
        <div style="display: flex; gap: 2rem; justify-content: center; flex-wrap: wrap;">
            <div style="text-align: center;">
                <div style="font-size: 2rem; color: #009688; margin-bottom: 0.5rem;">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <strong>Secure</strong><br>
                <small>Protected by authentication</small>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2rem; color: #009688; margin-bottom: 0.5rem;">
                    <i class="fas fa-bolt"></i>
                </div>
                <strong>Fast</strong><br>
                <small>Quick and efficient</small>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2rem; color: #009688; margin-bottom: 0.5rem;">
                    <i class="fas fa-users"></i>
                </div>
                <strong>Community</strong><br>
                <small>Help each other out</small>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>
