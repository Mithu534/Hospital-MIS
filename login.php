<?php
session_start();
include('db.php');  

if (isset($_POST['login'])) {
    $login_id = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Convert password to MD5 hash
    $password_md5 = md5($password);
 
    $sql = "SELECT NR, LOGIN_ID, NAME, PASSWORD, STATUS, LOCKFLAG 
            FROM NGES_HIS_USERS 
            WHERE LOGIN_ID = :login_id 
            AND PASSWORD = :password_md5";
    
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':login_id', $login_id);
    oci_bind_by_name($stid, ':password_md5', $password_md5);
    oci_execute($stid);

    if ($row = oci_fetch_assoc($stid)) {
        
        $status = $row['STATUS'] ?? 'active';
        $lockflag = $row['LOCKFLAG'] ?? 0;
        
        if (($status == 'active' || $status == '1' || $status == null) && 
            ($lockflag == 0 || $lockflag == null)) {
            
            // Login successful
            $_SESSION['login_id'] = $row['LOGIN_ID'];
            $_SESSION['user_name'] = $row['NAME'] ?? $row['LOGIN_ID'];
            $_SESSION['user_nr'] = $row['NR'];
            
            header('Location: welcome.php');
            exit;
        } else {
            $error = "Account is locked or inactive";
        }
    } else {
        $error = "Invalid login ID or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Hospital Management Information System</title>
    <style> 
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #e6f2e6;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
         
        .header {
            background-color: #80c080;
            color: white;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .project-title {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
        }
         
        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
 
        .login-box {
            background-color: #d4f0d4;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .login-title {
            color: #2d5a2d;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: bold;
            border-bottom: 2px solid #80c080;
            padding-bottom: 10px;
            display: inline-block;
        }
         
        .error {
            background-color: #ffebee;
            color: #d32f2f;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #d32f2f;
            text-align: left;
            font-size: 14px;
        }
         
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
            font-size: 15px;
        }
        
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #aaa;
            border-radius: 8px;
            font-size: 16px;
            background-color: white;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #80c080;
            box-shadow: 0 0 0 2px rgba(128, 192, 128, 0.2);
        }
         
        .login-btn {
            width: 100%;
            padding: 14px;
            background-color: #80c080;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .login-btn:hover {
            background-color: #66b366;
        }
        
        .login-btn:active {
            transform: scale(0.98);
        }
         
        @media (max-width: 480px) {
            .header {
                padding: 20px 15px;
            }
            
            .project-title {
                font-size: 22px;
            }
            
            .login-box {
                padding: 30px 20px;
                margin: 10px;
            }
            
            .login-title {
                font-size: 20px;
            }
        }
        
        @media (max-width: 320px) {
            .project-title {
                font-size: 20px;
            }
            
            .login-box {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Header with Project Title -->
    <div class="header">
        <div class="project-title">Hospital Management Information System</div>
    </div>
    
    <!-- Main Content Area -->
    <div class="main-content">
        <div class="login-box">
            <div class="login-title">User Login</div>
            
            <?php if(isset($error)): ?>
                <div class="error">
                    <strong>⚠️ Login Failed:</strong> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Login ID</label>
                    <input type="text" id="username" name="username" 
                           placeholder="Enter your Login ID" 
                           required 
                           autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Enter your password" 
                           required>
                </div>
                
                <button type="submit" name="login" class="login-btn">
                    SIGN IN
                </button>
            </form>
        </div>
    </div>
    
    <script> 
        document.getElementById('username').focus();
         
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
         
        document.addEventListener('DOMContentLoaded', function() {
            const loginBox = document.querySelector('.login-box');
            loginBox.style.opacity = '0';
            loginBox.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                loginBox.style.transition = 'opacity 0.5s, transform 0.5s';
                loginBox.style.opacity = '1';
                loginBox.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>