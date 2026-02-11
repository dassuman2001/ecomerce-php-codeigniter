<h2>Categories</h2>

<a href="/admin/categories/create">Add Category</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Action</th>
    </tr>

    <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= $cat['id'] ?></td>
            <td><?= $cat['name'] ?></td>
            <td>
                <a href="/admin/categories/delete/<?= $cat['id'] ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="/admin/dashboard">Back to Dashboard</a>
