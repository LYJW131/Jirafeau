<?php
header('Content-Type: text/html; charset=utf-8');
header('x-ua-compatible: ie=edge');

$page_title = (true === empty($cfg['title'])) ? t('JI_WEB_RE') : $cfg['title'];
$page_language = $cfg['lang'];
if ($page_language === 'auto') {
    foreach (t_visitor_langs() as $visitor_language) {
        if (t_get_raw_json($visitor_language) !== false) {
            $page_language = $visitor_language;
            break;
        }
    }
}
$page_language = str_replace('_', '-', $page_language);

$escape = function ($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="<?php echo $escape($page_language); ?>">
<head>
  <meta charset="utf-8">
  <title><?php echo $escape($page_title); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link id="shortcut_icon" rel="shortcut icon" href="<?php echo $escape('media/' . $cfg['style'] . '/favicon.ico'); ?>">
  <link id="stylesheet" rel="stylesheet" href="<?php echo $escape('media/' . $cfg['style'] . '/style.css.php'); ?>" type="text/css" />
<?php if (false === empty($cfg['logo'])): ?>
  <link rel="stylesheet" href="media/custom-logo.css" type="text/css" />
<?php endif; ?>
</head>
<body>
<script type="text/javascript" src="<?php echo 'lib/functions.js.php'; ?>"></script>
<script type="text/javascript" lang="Javascript">color_scheme_preferences();</script>
<div id="content">
  <h1<?php echo (false === empty($cfg['logo'])) ? ' class="custom-logo"' : ''; ?>>
    <a href="./">
<?php if (false === empty($cfg['logo'])): ?>
      <img src="<?php echo $escape($cfg['logo']); ?>" alt="<?php echo $escape($page_title); ?>">
<?php else: ?>
      <?php echo $escape($page_title); ?>
<?php endif; ?>
    </a>
  </h1>
