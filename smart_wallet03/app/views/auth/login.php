<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h1 class="text-3xl font-bold mb-4">Login</h1>

<form action="/login" method="POST" class="max-w-md mx-auto bg-gray-100 p-4 rounded">
    <label>Email:</label>
    <input type="email" name="email" class="border p-2 w-full mb-2">

    <label>Password:</label>
    <input type="password" name="password" class="border p-2 w-full mb-2">

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Se connecter</button>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
