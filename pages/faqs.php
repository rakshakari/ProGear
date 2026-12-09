<?php
require_once __DIR__ . '/../db.php';

// Fetch all FAQs
$stmt = $conn->prepare(
    'SELECT id, question, answer FROM faqs ORDER BY id DESC'
);

$stmt->execute();
$faqs = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FAQs | ProGear</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        .faq-container {
            max-width: 1000px;
            margin: 60px auto;
            padding: 30px 20px;
        }

        .faq-header {
            text-align: center;
            margin-bottom: 45px;
        }

        .faq-header h1 {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .faq-header p {
            color: #888;
            font-size: 16px;
        }

        .faq-item {
            background: #fff;
            color: #172033;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 22px;
            border: none;
            background: transparent;
            text-align: left;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question:hover {
            color: #2563eb;
        }

        .faq-answer {
            display: none;
            padding: 0 22px 22px;
            line-height: 1.7;
            color: #555;
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        .faq-icon {
            font-size: 22px;
            color: #2563eb;
        }

        .no-faqs {
            text-align: center;
            padding: 40px;
            color: #888;
        }

        @media (max-width: 600px) {
            .faq-header h1 {
                font-size: 30px;
            }

            .faq-question {
                font-size: 15px;
            }
        }
    </style>

</head>

<body>

<?php
// Include the existing website header if available
$header = __DIR__ . '/../includes/header.php';

if (file_exists($header)) {
    require $header;
}
?>

<main class="faq-container">

    <div class="faq-header">

        <h1>Frequently Asked Questions</h1>

        <p>
            Find answers to common questions about ProGear,
            our products and your orders.
        </p>

    </div>

    <?php if ($faqs->num_rows > 0): ?>

        <?php while ($faq = $faqs->fetch_assoc()): ?>

            <div class="faq-item">

                <button class="faq-question" type="button">

                    <span><?= e($faq['question']) ?></span>

                    <span class="faq-icon">+</span>

                </button>

                <div class="faq-answer">
                    <?= nl2br(e($faq['answer'])) ?>
                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="no-faqs">
            <p>No FAQs are available at the moment.</p>
        </div>

    <?php endif; ?>

</main>

<script>
    document.querySelectorAll('.faq-question').forEach(button => {

        button.addEventListener('click', function () {

            const item = this.closest('.faq-item');
            const icon = this.querySelector('.faq-icon');

            item.classList.toggle('active');

            icon.textContent = item.classList.contains('active') ? '−' : '+';

        });

    });
</script>

<?php
$footer = __DIR__ . '/../includes/footer.php';

if (file_exists($footer)) {
    require $footer;
}
?>

</body>
</html>