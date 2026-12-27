<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseDescription, CourseCategory, CourseLink, CourseImage, CourseAlt
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$data = [
    'title' => $record['CourseTitle'],
    'description' => $record['CourseDescription'],
    'category' => $record['CourseCategory'],
    'link' => $record['CourseLink'],
    'image' => $record['CourseImage'] ?? '',
    'alt' => $record['CourseAlt'] ?? '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = readCourse($_POST);
    $errors = validateCourse($data);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Course SET
                CourseTitle = :title, CourseDescription = :description,
                CourseCategory = :category, CourseLink = :link,
                CourseImage = :image, CourseAlt = :alt
             WHERE CourseID = :id'
        );
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'link' => $data['link'],
            'image' => $data['image'] === '' ? null : $data['image'],
            'alt' => $data['alt'] === '' ? $data['title'] : $data['alt'],
            'id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Edit Course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>
<section class="section">
    <h2>Edit Course</h2>
    <p class="section-description">Change the details and save.</p>
    <?php require __DIR__ . '/form.php'; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
