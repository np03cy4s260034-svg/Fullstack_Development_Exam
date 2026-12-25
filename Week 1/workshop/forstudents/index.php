<?php
require __DIR__ . '/functions.php';

$resources = [
    [
        'ResourceID'    => 1,
        'Title'         => 'PHP Manual',
        'Description'   => 'Official PHP documentation and function reference.',
        'CourseName'    => 'Full Stack Web Development',
        'ThumbnailFile' => null,
    ],
    [
        'ResourceID'    => 2,
        'Title'         => 'PDO Tutorial',
        'Description'   => 'How to connect to MySQL and run prepared statements safely.',
        'CourseName'    => 'Full Stack Web Development',
        'ThumbnailFile' => null,
    ],
    [
        'ResourceID'    => 3,
        'Title'         => 'MySQL Tutorial',
        'Description'   => 'Beginner-friendly guide to SQL queries and joins.',
        'CourseName'    => 'Databases',
        'ThumbnailFile' => null,
    ],
    [
        'ResourceID'    => 4,
        'Title'         => 'SQL JOIN Cheat Sheet',
        'Description'   => 'Quick reference for INNER, LEFT and RIGHT joins.',
        'CourseName'    => 'Databases',
        'ThumbnailFile' => null,
    ],
    [
        'ResourceID'    => 5,
        'Title'         => 'Intro to Algorithms',
        'Description'   => 'Loops, sorting and searching notes.',
        'CourseName'    => 'Programming Fundamentals',
        'ThumbnailFile' => null,
    ],
    [
        'ResourceID'    => 6,
        'Title'         => 'Python Basics',
        'Description'   => 'Variables, loops and functions for beginners.',
        'CourseName'    => 'Programming Fundamentals',
        'ThumbnailFile' => null,
    ],
    [
        'ResourceID'    => 7,
        'Title'         => 'CSS Grid Cheat Sheet',
        'Description'   => 'Quick visual reference for CSS Grid layouts.',
        'CourseName'    => 'Web Design',
        'ThumbnailFile' => null,
    ],
    [
        'ResourceID'    => 8,
        'Title'         => 'Flexbox Guide',
        'Description'   => 'Rows, columns and alignment with CSS Flexbox.',
        'CourseName'    => 'Web Design',
        'ThumbnailFile' => null,
    ],
];
?>
<?php require __DIR__ . '/header.php'; ?>

<section class="resource-grid">
<?php if (!$resources): ?>
    <p>No records found.</p>
<?php endif; ?>

<?php foreach ($resources as $row): ?>
    <article class="card">
        <?php if (!empty($row['ThumbnailFile'])): ?>
            <img
                src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                alt="<?= htmlspecialchars($row['Title']) ?>"
            >
        <?php else: ?>
            <img src="images/placeholder.png" alt="">
        <?php endif; ?>
        <h3><?= htmlspecialchars($row['Title']) ?></h3>
        <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
        <p><?= htmlspecialchars($row['CourseName']) ?></p>
        <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
        <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
    </article>
<?php endforeach; ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>
