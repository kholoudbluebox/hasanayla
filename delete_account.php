<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Account</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f7f9fc;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      padding: 20px;
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
    }

    h1 {
      color: #333;
      font-size: 24px;
      margin-bottom: 10px;
      text-align: center;
    }

    .warning {
      background: #fff3cd;
      border: 1px solid #ffc107;
      color: #856404;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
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
      font-size: 14px;
    }

    input[type="tel"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 16px;
      box-sizing: border-box;
    }

    input[type="tel"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: #007BFF;
      box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    }

    .delete-btn {
      width: 100%;
      padding: 12px;
      background-color: #dc3545;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .delete-btn:hover {
      background-color: #c82333;
    }

    .delete-btn:disabled {
      background-color: #6c757d;
      cursor: not-allowed;
    }

    .message {
      margin-top: 15px;
      padding: 12px;
      border-radius: 8px;
      text-align: center;
      font-size: 14px;
    }

    .message.success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .message.error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .hidden {
      display: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Delete Your Account</h1>
    <div class="warning">
      <strong>Warning:</strong> This action cannot be undone. Your account will be permanently deactivated.
    </div>

    <form id="deleteForm">
      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required autocomplete="off" autocorrect="off">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="off" autocorrect="off">
      </div>

      <button type="submit" class="delete-btn" id="deleteBtn">Delete Account</button>
    </form>

    <div id="message" class="message hidden"></div>
  </div>

  <script>
    // Get API base path from PHP (via config.php)
    const API_BASE = "<?php echo API_BASE; ?>";
    
    document.getElementById('deleteForm').addEventListener('submit', async function(e) {
      e.preventDefault();

      const phone = document.getElementById('phone').value.trim().replace(/\s/g, '');
      const password = document.getElementById('password').value;
      const deleteBtn = document.getElementById('deleteBtn');
      const messageDiv = document.getElementById('message');

      if (!phone || !password) {
        showMessage('Please fill in all fields.', 'error');
        return;
      }

      // Disable button during request
      deleteBtn.disabled = true;
      deleteBtn.textContent = 'Deleting...';
      messageDiv.classList.add('hidden');

      try {
        const formData = new FormData();
        formData.append('phone', phone);
        formData.append('password', password);

        const response = await fetch(API_BASE + 'users_delete_api.php', {
          method: 'POST',
          body: formData
        });

        const data = await response.json();

        if (data.status === 'success') {
          showMessage(data.message || 'Account deleted successfully.', 'success');
          document.getElementById('deleteForm').reset();
          // Optionally redirect after a delay
          setTimeout(() => {
            window.location.href = 'index.html';
          }, 3000);
        } else {
          showMessage(data.message || 'Failed to delete account. Please try again.', 'error');
        }
      } catch (error) {
        showMessage('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
      } finally {
        deleteBtn.disabled = false;
        deleteBtn.textContent = 'Delete Account';
      }
    });

    function showMessage(text, type) {
      const messageDiv = document.getElementById('message');
      messageDiv.textContent = text;
      messageDiv.className = 'message ' + type;
      messageDiv.classList.remove('hidden');
    }
  </script>
</body>
</html>
