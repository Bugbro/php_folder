<!DOCTYPE html>
<html>
<head>
<title>Select</title>
<link rel="stylesheet" href="<?= UrlHelper::asset('css/selector.css'); ?>">
</head>
<body>
<div class="selector-wrapper">
    <a href="<?= UrlHelper::page(['mode'=>'prefix','url_prefix'=>'canada']); ?>" class="panel dark-panel"></a>
    <a href="<?= UrlHelper::page(['mode'=>'prefix','url_prefix'=>'india']); ?>" class="panel white-panel"></a>
</div>
</body>
</html>