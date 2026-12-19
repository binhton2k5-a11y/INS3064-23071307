<?php
/**
 * INS3064 - Week 03 - Homework 03: Step 2 - Programming Survey Form
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Description: Collects programming preferences from registered users, validates selections
 *              on the server side, stores them in the session, and redirects to summary.php.
 */

session_start();

/**
 * Escape text safely for HTML output to prevent XSS.
 */
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Require registration to be completed before accessing the survey
if (!isset($_SESSION['registration']) || !is_array($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$errors = [];
$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$experiences = ['Beginner', 'Intermediate', 'Advanced'];
$interestOptions = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI/ML',
    'Game Development',
];

$savedSurvey = $_SESSION['survey'] ?? [];
$surveyValues = [
    'language' => is_string($savedSurvey['language'] ?? null) ? $savedSurvey['language'] : '',
    'experience' => is_string($savedSurvey['experience'] ?? null) ? $savedSurvey['experience'] : '',
    'interests' => is_array($savedSurvey['interests'] ?? null) ? $savedSurvey['interests'] : [],
];

// Validate survey submission on POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = $_POST['language'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $interests = $_POST['interests'] ?? [];

    $surveyValues['language'] = is_string($language) ? $language : '';
    $surveyValues['experience'] = is_string($experience) ? $experience : '';

    if (!is_array($interests)) {
        $interests = [];
    }
    $interests = array_values(array_filter($interests, 'is_string'));
    $surveyValues['interests'] = array_values(array_intersect($interestOptions, $interests));

    if (!in_array($surveyValues['language'], $languages, true)) {
        $errors['language'] = 'Please choose a programming language.';
    }
    if (!in_array($surveyValues['experience'], $experiences, true)) {
        $errors['experience'] = 'Please select your experience level.';
    }
    if ($surveyValues['interests'] === []) {
        $errors['interests'] = 'Select at least one interest.';
    }

    if ($errors === []) {
        $_SESSION['survey'] = $surveyValues;
        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programming Survey | Homework 03</title>
    <style>
        :root { font-family: Arial, sans-serif; color: #20312e; background: #f2f6f4; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 36px 16px; }
        main { width: min(100%, 720px); margin: 0 auto; }
        .eyebrow { margin: 0 0 8px; color: #39776b; font-size: .78rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        h1 { margin: 0; color: #174f45; font-size: 2rem; }
        .intro { margin: 10px 0 24px; color: #5d6d68; line-height: 1.55; }
        .panel { padding: 26px; border: 1px solid #d7e3df; border-radius: 8px; background: #fff; box-shadow: 0 12px 32px #183d3210; }
        .progress { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; color: #6a7975; font-size: .84rem; }
        .progress span { padding: 7px 11px; border: 1px solid #d9e2df; border-radius: 4px; }
        .progress .active { border-color: #24695b; background: #e8f3ef; color: #174f45; font-weight: 700; }
        .field { margin: 0 0 19px; }
        label, legend { display: block; margin-bottom: 8px; font-size: .95rem; font-weight: 700; }
        select { width: 100%; min-height: 43px; padding: 9px 11px; border: 1px solid #bdcbc6; border-radius: 4px; background: #fff; color: #20312e; font: inherit; }
        select:focus { outline: 3px solid #a8d5c7; border-color: #24695b; }
        fieldset { margin: 0; padding: 0; border: 0; }
        .choices { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .choices label { display: flex; align-items: center; gap: 9px; margin: 0; padding: 11px; border: 1px solid #d7e3df; border-radius: 4px; font-weight: 400; cursor: pointer; }
        .choices input { accent-color: #24695b; }
        .error { display: block; margin-top: 6px; color: #b42318; font-size: .86rem; }
        button { min-height: 44px; margin-top: 8px; padding: 0 18px; border: 0; border-radius: 4px; background: #175b4e; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #10483e; }
        footer { margin-top: 24px; text-align: center; color: #5d6d68; font-size: .84rem; }
        @media (max-width: 520px) {
            body { padding: 24px 12px; }
            .panel { padding: 19px; }
            h1 { font-size: 1.65rem; }
            .choices { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main>
    <p class="eyebrow">Homework 03 &middot; Registration Workflow</p>
    <h1>Your programming survey</h1>
    <p class="intro">A few quick choices help us learn what you enjoy building.</p>

    <div class="panel">
        <div class="progress">
            <span>01 &middot; Register</span>
            <span class="active">02 &middot; Survey</span>
            <span>03 &middot; Summary</span>
        </div>

        <form action="survey.php" method="post" novalidate>
            <div class="field">
                <label for="language">Favorite Programming Language</label>
                <select id="language" name="language" required>
                    <option value="">Choose a language</option>
                    <?php foreach ($languages as $language): ?>
                        <option value="<?php echo escapeHtml($language); ?>" <?php echo $surveyValues['language'] === $language ? 'selected' : ''; ?>>
                            <?php echo escapeHtml($language); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['language'])): ?>
                    <span class="error"><?php echo escapeHtml($errors['language']); ?></span>
                <?php endif; ?>
            </div>

            <fieldset class="field">
                <legend>Experience Level</legend>
                <div class="choices">
                    <?php foreach ($experiences as $experience): ?>
                        <label>
                            <input
                                type="radio"
                                name="experience"
                                value="<?php echo escapeHtml($experience); ?>"
                                <?php echo $surveyValues['experience'] === $experience ? 'checked' : ''; ?>
                                required
                            >
                            <?php echo escapeHtml($experience); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['experience'])): ?>
                    <span class="error"><?php echo escapeHtml($errors['experience']); ?></span>
                <?php endif; ?>
            </fieldset>

            <fieldset class="field">
                <legend>Interests (choose at least one)</legend>
                <div class="choices">
                    <?php foreach ($interestOptions as $interest): ?>
                        <label>
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="<?php echo escapeHtml($interest); ?>"
                                <?php echo in_array($interest, $surveyValues['interests'], true) ? 'checked' : ''; ?>
                            >
                            <?php echo escapeHtml($interest); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?>
                    <span class="error"><?php echo escapeHtml($errors['interests']); ?></span>
                <?php endif; ?>
            </fieldset>

            <button type="submit">View my summary</button>
        </form>
    </div>

    <footer>INS3064 &middot; Week 03 Homework 03 &middot; Hoang Hoa Binh (23071307)</footer>
</main>
</body>
</html>
