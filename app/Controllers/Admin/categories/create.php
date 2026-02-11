<h2>Add Category</h2>

<form method="post" action="/admin/categories/store">
    <?= csrf_field() ?>

    <input type="text" name="name" placeholder="Category Name" required>
    <br><br>

    <button type="submit">Save</button>
</form>

<a href="/admin/categories">Back</a>
