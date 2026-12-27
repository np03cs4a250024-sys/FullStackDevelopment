<?php
// Shared form for add.php and edit.php
// Needs: $errors, $data, $buttonText
?>
<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" class="form-box">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($data['title']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= htmlspecialchars($data['description']) ?></textarea>

    <label for="category">Category</label>
    <select id="category" name="category">
        <option value="">-- Choose --</option>
        <?php foreach (CATEGORIES as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>" <?= $data['category'] === $cat ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="link">Link (https://...)</label>
    <input type="text" id="link" name="link" value="<?= htmlspecialchars($data['link']) ?>">

    <label for="image">Image path (optional, e.g. images/study.jpg)</label>
    <input type="text" id="image" name="image" value="<?= htmlspecialchars($data['image']) ?>">

    <label for="alt">Image description (optional)</label>
    <input type="text" id="alt" name="alt" value="<?= htmlspecialchars($data['alt']) ?>">

    <button type="submit" class="btn"><?= htmlspecialchars($buttonText) ?></button>
    <a href="index.php" class="cancel-link">Cancel</a>
</form>
