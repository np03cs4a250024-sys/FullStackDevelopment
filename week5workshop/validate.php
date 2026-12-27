<?php
// Allowed categories (fixed safe list)
const CATEGORIES = ['Programming', 'Web Design', 'Study', 'Practice'];

function emptyCourse(): array
{
    return ['title' => '', 'description' => '', 'category' => '',
            'link' => '', 'image' => '', 'alt' => ''];
}

function readCourse(array $src): array
{
    $data = [];
    foreach (emptyCourse() as $key => $_) {
        $data[$key] = trim((string) ($src[$key] ?? ''));
    }
    return $data;
}

function validateCourse(array $d): array
{
    $errors = [];

    if ($d['title'] === '' || mb_strlen($d['title']) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if ($d['description'] === '' || mb_strlen($d['description']) > 500) {
        $errors[] = 'Description is required and must be 500 characters or fewer.';
    }
    if (!in_array($d['category'], CATEGORIES, true)) {
        $errors[] = 'Please choose a valid category.';
    }
    if ($d['link'] === '' || mb_strlen($d['link']) > 255
        || !filter_var($d['link'], FILTER_VALIDATE_URL)
        || !preg_match('#^https?://#i', $d['link'])) {
        $errors[] = 'Link must be a valid web address starting with http:// or https://.';
    }
    if ($d['image'] !== '' && !preg_match('#^(images|uploads)/[A-Za-z0-9._-]{1,200}$#', $d['image'])) {
        $errors[] = 'Image must look like images/photo.jpg (letters, numbers, . _ - only).';
    }
    if (mb_strlen($d['alt']) > 150) {
        $errors[] = 'Image description must be 150 characters or fewer.';
    }
    return $errors;
}
