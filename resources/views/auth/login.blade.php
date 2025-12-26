<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | DompetKu</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow-md w-96">
    <h1 class="text-2xl font-bold text-center mb-6">Login DompetKu</h1>

    @if(session('error'))
        <div class="bg-red-100 text-red-600 p-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email"
                class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password"
                class="w-full border rounded p-2">
        </div>

        <button
            class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
            Login
        </button>
    </form>
</div>

</body>
</html>



