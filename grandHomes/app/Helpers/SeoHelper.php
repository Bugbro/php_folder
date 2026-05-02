<?php
class SeoHelper{
    public static function render($seo=[]){
        $title = $seo['meta_title'] ?? 'Website';
        $desc = $seo['meta_description'] ?? '';
        $canonical = self::canonical();
        echo "<title>{$title}</title>";
        echo "<meta name='description' content='{$desc}'>";
        echo "<link rel='canonical' href='{$canonical}'>";
    }
    public static function canonical(){
        $route = $_GET['route'] ?? '';
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        return $protocol.$_SERVER['HTTP_HOST'].'/'.trim($route,'/');
    }
}
