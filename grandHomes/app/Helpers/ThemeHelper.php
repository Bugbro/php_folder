<?php
class ThemeHelper{
    public static function assets($site){
        echo '<link rel="stylesheet" href="'.UrlHelper::asset('css/common.css').'">';
        if(($site['theme'] ?? '') !== 'default'){
            echo '<link rel="stylesheet" href="'.UrlHelper::asset('css/theme-'.$site['theme'].'.css').'">';
        }
    }
}
