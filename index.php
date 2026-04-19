<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Email Auth</title>
</head>
<body>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">
        <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Contact Information</h2>
            
            <form id="email-Auth" class="space-y-4">
                <div>
                    <label for="user-name" class="block text-sm font-medium text-gray-700 mb-1">
                        Full Name
                    </label>
                    <input 
                        type="text" 
                        id="user-name" 
                        required
                        placeholder="John Doe"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                    >
                </div>

                <div>
                    <label for="user-email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="user-email" 
                        required
                        placeholder="john@example.com"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                    >
                </div>

                <button 
                    type="submit" 
                    id="verify-btn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition-colors duration-200"
                >
                    Verify
                </button>
            </form>
        </div>
    </div>

    <!-- <script>
        const emailAuth = document.getElementById('email-Auth');
        const userName = document.getElementById('user-name');
        const userEmail = document.getElementById('user-email');

        emailAuth.addEventListener('submit', (e) => {
            // Prevent the default form submission
            e.preventDefault();

            // Basic validation check
            if (userName.value.trim() !== "" && userEmail.value.trim() !== "") {
                // Option A: Navigate directly
                // window.location.href = "verify.php";

                // Option B: Navigate with data (Query Parameters)
                window.location.href = `verify.php?name=${encodeURIComponent(userName.value)}&email=${encodeURIComponent(userEmail.value)}`;
            } else {
                alert("Please fill in all fields.");
            }
        });
    </script> -->
</body>
</html>