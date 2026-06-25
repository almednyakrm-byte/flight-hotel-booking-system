<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #0f0f0f, #0f0f0f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        .glassmorphic {
            background-image: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)), linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: overlay, overlay;
            backdrop-filter: blur(30px);
            border-radius: 20px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="h-screen w-screen flex justify-center items-center bg-gray-900">
        <div class="glassmorphic w-96 p-10 bg-white rounded-lg shadow-2xl">
            <h1 class="text-3xl font-bold text-emerald-600 text-center mb-5">Login</h1>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 text-xs italic"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <div id="password-error" class="text-red-500 text-xs italic"></div>
                </div>
                <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Login</button>
                <p class="text-gray-700 text-sm text-center mt-2">Don't have an account? <a href="register.php" class="text-teal-500 hover:text-teal-700">Register</a></p>
            </form>
            <div id="response"></div>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const responseDiv = document.getElementById('response');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });

                const data = await response.json();
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    responseDiv.innerHTML = `<div class="bg-red-500 text-white p-2 rounded mb-2">${data.message}</div>`;
                }
            } catch (error) {
                responseDiv.innerHTML = `<div class="bg-red-500 text-white p-2 rounded mb-2">Error: ${error.message}</div>`;
            }
        });
    </script>
</body>
</html>


This code creates a premium login page with a glassmorphic layout, gradients, and a form for username and password. It uses the Tailwind CSS CDN for styling and includes a beautiful glassmorphic layout with gradients. The form includes validation rules for username and password using standard HTML input pattern validators. The AJAX JavaScript code uses the fetch API to submit the credentials to the backend and handle the response or error alerts dynamically. The direct link to the register page is also included.