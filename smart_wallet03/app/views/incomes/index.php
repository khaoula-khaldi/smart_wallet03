<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h1 class="text-3xl font-bold mb-4">Revenus</h1>

<a href="/income/create" class="bg-blue-500 text-white px-4 py-2 rounded">Ajouter un revenu</a>

<table class="table-auto w-full mt-4">
    <thead>
        <tr>
            <th class="px-4 py-2">Montant</th>
            <th class="px-4 py-2">Catégorie</th>
            <th class="px-4 py-2">Description</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($incomes as $income): ?>
        <tr>
            <td class="border px-4 py-2"><?= htmlspecialchars($income['amount']) ?> MAD</td>
            <td class="border px-4 py-2"><?= htmlspecialchars($income['category_name']) ?></td>
            <td class="border px-4 py-2"><?= htmlspecialchars($income['description']) ?></td>
            <td class="border px-4 py-2">
                <a href="/income/delete/<?= $income['id'] ?>" class="text-red-500">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
