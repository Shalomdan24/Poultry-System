<?php
class UserController {
    private $user;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    public function register($data) {
        $errors = [];
        
        // Validate required fields
        if (empty($data['full_name'])) {
            $errors[] = 'Full name is required';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address';
        }
        
        if (empty($data['username'])) {
            $errors[] = 'Username is required';
        } elseif (strlen($data['username']) < 3) {
            $errors[] = 'Username must be at least 3 characters long';
        }
        
        if (empty($data['password'])) {
            $errors[] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters long';
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = 'Passwords do not match';
        }
        
        // If no validation errors, proceed with registration
        if (empty($errors)) {
            // Check if username or email already exists
            if ($this->user->usernameExists($data['username'])) {
                $errors[] = 'Username already exists';
            }
            
            if ($this->user->emailExists($data['email'])) {
                $errors[] = 'Email already exists';
            }
            
            // If still no errors, create the user
            if (empty($errors)) {
                if ($this->user->register($data['full_name'], $data['email'], $data['username'], $data['password'])) {
                    return ['success' => true, 'message' => 'Registration successful! Please log in.'];
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
            }
        }
        
        return ['success' => false, 'errors' => $errors];
    }

    public function login($username, $password) {
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password are required'];
        }
        
        $user_data = $this->user->login($username, $password);
        if ($user_data) {
            return ['success' => true, 'user' => $user_data];
        } else {
            return ['success' => false, 'message' => 'Invalid username or password'];
        }
    }
}
?>
