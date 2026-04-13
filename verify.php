<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Verify OTP</h1>
            <p class="text-gray-500 mt-2">Enter the 6-digit code sent to your device.</p>
        </div>

        <form id="otp-form" class="space-y-6">
            <div class="flex justify-between gap-2" id="otp-inputs">
                <input type="number" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="w-12 h-14 text-center text-2xl font-extrabold border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-all" />
                <input type="number" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="w-12 h-14 text-center text-2xl font-extrabold border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-all" />
                <input type="number" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="w-12 h-14 text-center text-2xl font-extrabold border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-all" />
                <input type="number" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="w-12 h-14 text-center text-2xl font-extrabold border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-all" />
                <input type="number" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="w-12 h-14 text-center text-2xl font-extrabold border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-all" />
                <input type="number" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="w-12 h-14 text-center text-2xl font-extrabold border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-all" />
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors shadow-lg shadow-blue-200">
                Verify Account
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-sm text-gray-500">
                Didn't receive a code? <a href="#" class="text-blue-600 font-medium hover:underline">Resend</a>
            </p>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('#otp-inputs input');

        inputs.forEach((input, index) => {
            // Handle typing
            input.addEventListener('input', (e) => {
                if (e.target.value.length > 1) {
                    e.target.value = e.target.value.slice(0, 1);
                }
                // Move to next input if value is entered
                if (e.target.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            // Handle backspace
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });

        document.getElementById('otp-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const otp = Array.from(inputs).map(i => i.value).join('');
            alert(`Verifying OTP: ${otp}`);
        });
    </script>
</body>
</html>