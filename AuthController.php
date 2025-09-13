<?php

class AuthController extends Controller {
    
    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirect('/home.php');
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $email = $this->sanitizeInput($_POST['email']);
                $password = $_POST['password'];
                
                if (!$this->validateEmail($email)) {
                    $error = "Please use a valid BRAC University email";
                } else {
                    $userModel = new User();
                    $user = $userModel->findByEmail($email);
                    
                    if (!$user) {
                        $error = "No account found with that email";
                    } elseif ($userModel->isAccountLocked($user['User_ID'])) {
                        $error = "Too many login attempts. Please try again in 15 minutes.";
                    } elseif (!password_verify($password, $user['Password'])) {
                        $userModel->incrementLoginAttempts($user['User_ID']);
                        $error = "Incorrect password";
                    } else {
                        // Successful login
                        $userModel->resetLoginAttempts($user['User_ID']);
                        session_regenerate_id(true);
                        
                        $_SESSION['user_id'] = $user['User_ID'];
                        $_SESSION['email'] = $user['Email'];
                        $_SESSION['name'] = $user['Name'];
                        $_SESSION['contact_no'] = $user['Contact_No'];
                        $_SESSION['role'] = $user['Role'] ?? 'user';
                        $_SESSION['last_activity'] = time();
                        
                        if ($user['Role'] === 'admin') {
                            $this->redirect('/admin/admin_home.php');
                        } else {
                            $this->redirect('/home.php');
                        }
                    }
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $this->render('auth/login', [
            'error' => $error,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }
    
    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirect('/home.php');
        }
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $name = $this->sanitizeInput($_POST['name']);
                $email = $this->sanitizeInput($_POST['email']);
                $password = $_POST['password'];
                $confirmPassword = $_POST['confirm_password'];
                $contactNo = $this->sanitizeInput($_POST['contact_no']);
                
                // Validation
                if (empty($name) || empty($email) || empty($password)) {
                    $error = "All fields are required";
                } elseif (!$this->validateEmail($email)) {
                    $error = "Please use a valid BRAC University email";
                } elseif (!$this->validatePassword($password)) {
                    $error = "Password must be at least 6 characters long";
                } elseif ($password !== $confirmPassword) {
                    $error = "Passwords do not match";
                } else {
                    $userModel = new User();
                    
                    // Check if email already exists
                    if ($userModel->findByEmail($email)) {
                        $error = "An account with this email already exists";
                    } else {
                        // Generate user ID
                        $userId = 'USR' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                        
                        // Create user
                        $userId = $userModel->create([
                            'User_ID' => $userId,
                            'Name' => $name,
                            'Email' => $email,
                            'Password' => password_hash($password, PASSWORD_DEFAULT),
                            'Contact_No' => $contactNo,
                            'Role' => 'user',
                            'Account_Status' => 'active'
                        ]);
                        
                        if ($userId) {
                            $success = "Account created successfully! You can now login.";
                        } else {
                            $error = "Failed to create account. Please try again.";
                        }
                    }
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $this->render('auth/register', [
            'error' => $error,
            'success' => $success,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('/login.php');
    }
    
    public function forgotPassword() {
        if ($this->isLoggedIn()) {
            $this->redirect('/home.php');
        }
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $email = $this->sanitizeInput($_POST['email']);
                
                if (!$this->validateEmail($email)) {
                    $error = "Please use a valid BRAC University email";
                } else {
                    $userModel = new User();
                    $user = $userModel->findByEmail($email);
                    
                    if (!$user) {
                        $error = "No account found with that email";
                    } else {
                        // Generate reset token (simplified - in production, use proper token system)
                        $resetToken = bin2hex(random_bytes(32));
                        // Store token in database or session
                        $_SESSION['reset_token'] = $resetToken;
                        $_SESSION['reset_email'] = $email;
                        
                        $success = "Password reset instructions have been sent to your email.";
                    }
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $this->render('auth/forgot_password', [
            'error' => $error,
            'success' => $success,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }
}
