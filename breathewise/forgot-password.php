<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BreatheWise - Forgot Password</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background:
        radial-gradient(circle at 20% 80%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(0, 255, 136, 0.05) 0%, transparent 50%);
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    .forgot-container {
      background: rgba(15, 15, 25, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(0, 255, 136, 0.3);
      border-radius: 24px;
      padding: 48px;
      width: 100%;
      max-width: 400px;
      position: relative;
      z-index: 10;
      box-shadow:
        0 0 40px rgba(0, 255, 136, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .forgot-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .logo-container {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }

    .logo-text {
      font-size: 32px;
      font-weight: 700;
      background: linear-gradient(135deg, #00ff88 0%, #00ffaa 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
    }

    .forgot-subtitle {
      color: #a0a0a0;
      font-size: 16px;
      font-weight: 400;
      line-height: 1.5;
    }

    .forgot-form {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .form-label {
      color: #ffffff;
      font-size: 14px;
      font-weight: 500;
    }

    .form-input {
      background: rgba(25, 25, 35, 0.8);
      border: 1px solid rgba(0, 255, 136, 0.2);
      border-radius: 12px;
      padding: 16px;
      color: #ffffff;
      font-size: 16px;
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
      outline: none;
    }

    .form-input:focus {
      border-color: #00ff88;
      box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
      background: rgba(25, 25, 35, 0.9);
    }

    .form-input::placeholder {
      color: #666;
    }

    .form-description {
      color: #a0a0a0;
      font-size: 14px;
      line-height: 1.4;
      margin-bottom: 8px;
      text-align: center;
    }

    .reset-button {
      background: linear-gradient(135deg, #00ff88 0%, #00ffaa 100%);
      border: none;
      border-radius: 12px;
      padding: 16px;
      color: #0a0a0a;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 8px;
    }

    .reset-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(0, 255, 136, 0.4);
    }

    .reset-button:active {
      transform: translateY(0);
    }

    .reset-button:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    .divider {
      text-align: center;
      margin: 32px 0;
      position: relative;
      color: #666;
      font-size: 14px;
    }

    .divider::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 1px;
      background: rgba(0, 255, 136, 0.2);
      z-index: 1;
    }

    .divider span {
      background: rgba(15, 15, 25, 0.95);
      padding: 0 16px;
      position: relative;
      z-index: 2;
    }

    .back-link {
      text-align: center;
      margin-top: 24px;
    }

    .back-link a {
      color: #00ff88;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .back-link a:hover {
      color: #00ffaa;
      text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
    }

    .error-message {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.3);
      border-radius: 8px;
      padding: 12px;
      color: #fca5a5;
      font-size: 14px;
      text-align: center;
      margin-bottom: 16px;
      display: none;
    }

    .success-message {
      background: rgba(34, 197, 94, 0.1);
      border: 1px solid rgba(34, 197, 94, 0.3);
      border-radius: 8px;
      padding: 12px;
      color: #86efac;
      font-size: 14px;
      text-align: center;
      margin-bottom: 16px;
      display: none;
    }

    .info-message {
      background: rgba(59, 130, 246, 0.1);
      border: 1px solid rgba(59, 130, 246, 0.3);
      border-radius: 8px;
      padding: 12px;
      color: #93c5fd;
      font-size: 14px;
      text-align: center;
      margin-bottom: 16px;
      display: none;
    }

    /* Loading spinner */
    .spinner {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 2px solid rgba(10, 10, 10, 0.3);
      border-radius: 50%;
      border-top-color: #00ff88;
      animation: spin 1s ease-in-out infinite;
      margin-right: 8px;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* Security icon */
    .security-icon {
      width: 64px;
      height: 64px;
      stroke: #00ff88;
      margin: 0 auto 24px;
      display: block;
    }

    /* Responsive design */
    @media (max-width: 480px) {
      .forgot-container {
        margin: 20px;
        padding: 32px 24px;
      }

      .logo-text {
        font-size: 28px;
      }

      .security-icon {
        width: 48px;
        height: 48px;
      }
    }
  </style>
</head>
<body>
  <div class="forgot-container">
    <div class="forgot-header">
      <div class="logo-container">
        <h1 class="logo-text">BreatheWise</h1>
      </div>
      <p class="forgot-subtitle">Reset your password</p>
      <svg class="security-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
        <circle cx="12" cy="16" r="1"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
    </div>

    <div id="errorMessage" class="error-message"></div>
    <div id="successMessage" class="success-message"></div>
    <div id="infoMessage" class="info-message"></div>

    <form class="forgot-form" id="forgotPasswordForm">
      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-input"
          placeholder="Enter your email address"
          required
        />
      </div>

      <p class="form-description">
        Enter your email address and we'll send you a link to reset your password.
        Make sure to check your spam folder if you don't see the email.
      </p>

      <button type="submit" class="reset-button" id="resetButton">
        <span id="buttonText">Send Reset Link</span>
      </button>
    </form>

    <div class="divider">
      <span>Remember your password?</span>
    </div>

    <div class="back-link">
      <a href="login.html">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Back to Login
      </a>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const forgotForm = document.getElementById('forgotPasswordForm');
      const resetButton = document.getElementById('resetButton');
      const buttonText = document.getElementById('buttonText');
      const errorMessage = document.getElementById('errorMessage');
      const successMessage = document.getElementById('successMessage');
      const infoMessage = document.getElementById('infoMessage');
      const email = document.getElementById('email');

      function showError(message) {
        errorMessage.textContent = message;
        errorMessage.style.display = 'block';
        successMessage.style.display = 'none';
        infoMessage.style.display = 'none';
      }

      function showSuccess(message) {
        successMessage.textContent = message;
        successMessage.style.display = 'block';
        errorMessage.style.display = 'none';
        infoMessage.style.display = 'none';
      }

      function showInfo(message) {
        infoMessage.textContent = message;
        infoMessage.style.display = 'block';
        errorMessage.style.display = 'none';
        successMessage.style.display = 'none';
      }

      function hideMessages() {
        errorMessage.style.display = 'none';
        successMessage.style.display = 'none';
        infoMessage.style.display = 'none';
      }

      function setLoading(isLoading) {
        resetButton.disabled = isLoading;
        if (isLoading) {
          buttonText.innerHTML = '<span class="spinner"></span>Sending...';
        } else {
          buttonText.textContent = 'Send Reset Link';
        }
      }

      forgotForm.addEventListener('submit', function(e) {
        e.preventDefault();
        hideMessages();
        setLoading(true);

        const emailValue = email.value.trim();

        // Simple validation
        if (!emailValue) {
          showError('Please enter your email address');
          setLoading(false);
          return;
        }

        if (!emailValue.includes('@')) {
          showError('Please enter a valid email address');
          setLoading(false);
          return;
        }

        // Call the forgot password API
        fetch('api/forgot-password.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ email: emailValue })
        })
        .then(response => response.json())
        .then(data => {
          setLoading(false);
          if (data.success) {
            showSuccess('Password reset link sent to your email!');

            // Show info about checking email
            setTimeout(() => {
              showInfo('Please check your email inbox or spam folder and click the reset link.');
            }, 2000);
          } else {
            showError(data.message);
          }
        })
        .catch(error => {
          setLoading(false);
          showError('Failed to send reset code. Please try again.');
          console.error('Error:', error);
        });
      });

      // Real-time validation
      email.addEventListener('input', function() {
        if (this.value && !this.checkValidity()) {
          this.style.borderColor = 'rgba(239, 68, 68, 0.5)';
        } else {
          this.style.borderColor = 'rgba(0, 255, 136, 0.2)';
        }
      });

      // Auto-focus email field
      email.focus();

      // Add resend code functionality
      let resendTimeout;
      let resendButton = document.createElement('button');
      resendButton.type = 'button';
      resendButton.className = 'reset-button';
      resendButton.style.marginTop = '16px';
      resendButton.style.background = 'rgba(0, 255, 136, 0.1)';
      resendButton.style.border = '1px solid rgba(0, 255, 136, 0.3)';
      resendButton.style.color = '#00ff88';
      resendButton.textContent = 'Resend Reset Code';
      resendButton.style.display = 'none';

      forgotForm.appendChild(resendButton);

      resendButton.addEventListener('click', function() {
        const emailValue = email.value.trim();

        if (!emailValue) {
          showError('Please enter your email address first');
          return;
        }

        resendButton.disabled = true;
        resendButton.textContent = 'Sending...';

        fetch('api/resend-reset-code.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ email: emailValue })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            showSuccess('Password reset code sent again! Please check your email.');
            // Disable resend for 60 seconds
            resendButton.disabled = true;
            resendButton.textContent = 'Code Sent (60s)';
            let countdown = 60;
            resendTimeout = setInterval(() => {
              countdown--;
              resendButton.textContent = `Resend Code (${countdown}s)`;
              if (countdown <= 0) {
                clearInterval(resendTimeout);
                resendButton.disabled = false;
                resendButton.textContent = 'Resend Reset Code';
              }
            }, 1000);
          } else {
            showError(data.message);
            resendButton.disabled = false;
            resendButton.textContent = 'Resend Reset Code';
          }
        })
        .catch(error => {
          showError('Failed to resend code. Please try again.');
          resendButton.disabled = false;
          resendButton.textContent = 'Resend Reset Code';
          console.error('Error:', error);
        });
      });

      forgotForm.addEventListener('submit', function(e) {
        e.preventDefault();
        hideMessages();
        setLoading(true);

        const emailValue = email.value.trim();

        // Simple validation
        if (!emailValue) {
          showError('Please enter your email address');
          setLoading(false);
          return;
        }

        if (!emailValue.includes('@')) {
          showError('Please enter a valid email address');
          setLoading(false);
          return;
        }

        // Call the forgot password API
        fetch('api/forgot-password.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ email: emailValue })
        })
        .then(response => response.json())
        .then(data => {
          setLoading(false);
          if (data.success) {
            showSuccess('Password reset link sent to your email!');

            // Show resend button after successful send
            resendButton.style.display = 'block';

            // Show info about checking email
            setTimeout(() => {
              showInfo('Please check your email inbox or spam folder and click the reset link.');
            }, 2000);
          } else {
            showError(data.message);
          }
        })
        .catch(error => {
          setLoading(false);
          showError('Failed to send reset code. Please try again.');
          console.error('Error:', error);
        });
      });
    });
  </script>
</body>
</html>
