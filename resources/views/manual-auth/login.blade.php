<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-sm border-t-4 border-blue-500">
    <h1 class="text-3xl font-bold text-center text-blue-700 mb-6">Form Login</h1>

    <form action="{{ route('loginProses') }}" method="post" class="space-y-5">
      @csrf

      <div>
        <label class="block mb-1 text-sm font-medium text-blue-800">Email</label>
        <input
          type="text"
          name="email"
          placeholder="Masukkan email..."
          class="w-full px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-blue-50 placeholder-blue-400 text-blue-900"
        />
      </div>

      <div>
        <label class="block mb-1 text-sm font-medium text-blue-800">Password</label>
        <input
          type="password"
          name="password"
          placeholder="Masukkan password..."
          class="w-full px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-blue-50 placeholder-blue-400 text-blue-900"
        />
      </div>

      <button
        type="submit"
        class="w-full py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200"
      >
        Login
      </button>
    </form>
  </div>
</body>
</html>
