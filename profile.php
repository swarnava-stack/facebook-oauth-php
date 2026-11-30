<?php
// Initialize the session - is required to check the login state.
session_start();
// Check if the user is logged in, if not then redirect to login page
if (!isset($_SESSION['facebook_loggedin'])) {
    header('Location: login.php');
    exit;
}
// Retrieve session variables
$facebook_loggedin = $_SESSION['facebook_loggedin'];
$facebook_email = htmlspecialchars($_SESSION['facebook_email'], ENT_QUOTES, 'UTF-8');
$facebook_name = htmlspecialchars($_SESSION['facebook_name'], ENT_QUOTES, 'UTF-8');
$facebook_picture = htmlspecialchars($_SESSION['facebook_picture'], ENT_QUOTES, 'UTF-8');
function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function fb_activity($icon, $label, $res, $type) {
    if (!empty($res['error'])) {
        $html = '<span class="muted">Not available: ' . h($res['error']['message'] ?? 'unknown error') . '</span>';
    } elseif (empty($res['data'])) {
        $html = '<span class="muted">No data returned</span>';
    } elseif ($type === 'chips') {
        $html = '<div class="chips">';
        foreach ($res['data'] as $item) {
            $html .= '<span class="chip">' . h($item['name'] ?? ($item['id'] ?? '')) . '</span>';
        }
        $html .= '</div>';
    } elseif ($type === 'thumbs') {
        $count = 0;
        $html = '<div class="thumbs">';
        foreach ($res['data'] as $item) {
            if (!empty($item['picture'])) {
                $html .= '<img src="' . h($item['picture']) . '" alt="Photo" loading="lazy">';
                $count++;
            }
        }
        $html .= '</div>';
        if (!$count) {
            $html = '<span class="muted">No photos returned</span>';
        }
    } else {
        $html = '<ul class="post-list">';
        foreach ($res['data'] as $item) {
            $text = $item['message'] ?? ($item['story'] ?? ($item['description'] ?? 'Untitled'));
            $date = !empty($item['created_time']) ? date('j M Y', strtotime($item['created_time'])) : '';
            $html .= '<li>' . h($text) . '<small>' . h($date) . '</small></li>';
        }
        $html .= '</ul>';
    }
    echo '<div class="row"><div class="icon"><i class="fa-solid ' . h($icon) . '"></i></div>'
       . '<div class="wrap"><strong>' . h($label) . '</strong>' . $html . '</div></div>';
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,minimum-scale=1">
        <title>Profile</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="style.css" rel="stylesheet" type="text/css">
    </head>
    <body>

        <div class="content home">

            <div class="profile-picture">
                <img src="<?=$facebook_picture?>" alt="<?=$facebook_name?>" width="100" height="100">
            </div>

     <div class="profile-groups">

<?php
$p    = $_SESSION['facebook_profile'] ?? [];
$bd   = !empty($p['birthday']) ? DateTime::createFromFormat('m/d/Y', $p['birthday']) : false;
$link = $p['link'] ?? '';

$groups = [
    'Basic info' => [
        ['fa-user',      'Name',        $_SESSION['facebook_name'] ?? null],
        ['fa-envelope',  'Email',       $_SESSION['facebook_email'] ?? null],
        ['fa-id-card',   'Facebook ID', $p['id'] ?? null],
        ['fa-signature', 'First name',  $p['first_name'] ?? null],
        ['fa-pen-nib',   'Last name',   $p['last_name'] ?? null],
    ],
    'Personal details' => [
        ['fa-venus-mars',     'Gender',       isset($p['gender']) ? ucfirst($p['gender']) : null],
        ['fa-cake-candles',   'Birthday',     $bd ? $bd->format('j F Y') : ($p['birthday'] ?? null)],
        ['fa-hourglass-half', 'Age',          $bd ? $bd->diff(new DateTime())->y : null],
        ['fa-calendar-days',  'Age range',    isset($p['age_range']['min']) ? $p['age_range']['min'] . '+' : null],
        ['fa-house',          'Hometown',     $p['hometown']['name'] ?? null],
        ['fa-location-dot',   'Location',     $p['location']['name'] ?? null],
        ['fa-link',           'Profile link', $link ?: null, true],
    ],
];

foreach ($groups as $title => $rows):
    $rows = array_filter($rows, function ($r) { return $r[2] !== null && $r[2] !== ''; });
    if (!$rows) continue;
?>
    <section class="group">
        <h2><?= h($title) ?></h2>
        <?php foreach ($rows as $r): ?>
        <div class="row">
            <div class="icon"><i class="fa-solid <?= h($r[0]) ?>"></i></div>
            <div class="wrap">
                <strong><?= h($r[1]) ?></strong>
                <?php if (!empty($r[3]) && strpos((string)$r[2], 'https://') === 0): ?>
                    <span><a href="<?= h($r[2]) ?>" target="_blank" rel="noopener">Open profile link</a></span>
                <?php else: ?>
                    <span><?= h($r[2]) ?></span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
<?php endforeach; ?>

    <section class="group">
        <h2>Activity</h2>
        <?php
        fb_activity('fa-newspaper',  'Posts',   $_SESSION['facebook_posts']   ?? [], 'list');
        fb_activity('fa-user-group', 'Friends', $_SESSION['facebook_friends'] ?? [], 'chips');
        fb_activity('fa-thumbs-up',  'Likes',   $_SESSION['facebook_likes']   ?? [], 'chips');
        fb_activity('fa-image',      'Photos',  $_SESSION['facebook_photos']  ?? [], 'thumbs');
        fb_activity('fa-video',      'Videos',  $_SESSION['facebook_videos']  ?? [], 'list');
?>
    </section>

</div>

            <a href="logout.php" class="logout-btn">
                <span class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/></svg>
                </span>
                Logout
            </a>

        </div>

    </body>
</html>