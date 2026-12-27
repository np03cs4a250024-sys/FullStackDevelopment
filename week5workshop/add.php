<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';

$errors = [];
$data = emptyCourse();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = readCourse($_POST);
    $errors = validateCourse($data);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Course
                (CourseTitle, CourseDescription, CourseCategory, CourseLink, CourseImage, CourseAlt)
             VALUES (:title, :description, :category, :link, :image, :alt)'
        );
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'link' => $data['link'],
            'image' => $data['image'] === '' ? null : $data['image'],
            'alt' => $data['alt'] === '' ? $data['title'] : $data['alt'],
        ]);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Add Course';
$buttonText = 'Add';
require __DIR__ . '/header.php';
?>
<section class="section">
    <h2>Add Course</h2>
    <p class="section-description">Fill in the details to add a new course.</p>
    <?php require __DIR__ . '/form.php'; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
