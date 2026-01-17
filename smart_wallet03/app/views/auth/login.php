<div class="flex items-center justify-center h-screen">
    <form method="POST" class="bg-white p-8 rounded shadow-md w-96">

        <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>

        <?php if(isset($error)): ?>
            <p class="text-red-500 mb-4"><?= $error ?></p>
        <?php endif; ?>

        <input 
            type="email" 
            name="email"
            placeholder="Email"
            class="w-full p-2 mb-4 border rounded"
            required
        >

        <input 
            type="password" 
            name="password"
            placeholder="Password"
            class="w-full p-2 mb-4 border rounded"
            required
        >

        <button class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
            Login
        </button>

        <p class="mt-4 text-center text-sm">
            No account ?
            <a href="/auth/register" class="text-blue-600">Register</a>
        </p>
    </form>
</div>
