<?php
class UrlHelper
{
    public static function base($site = null)
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'];
        $folder = PROJECT_FOLDER;

        if($site && $site['mode'] == 'domain' && !empty($site['domain_name'])){
            return $protocol.$site['domain_name'];
        }

        return $protocol.$host.$folder;
    }

    public static function page($site,$slug='home')
    {
        $base = self::base($site);

        if($site['mode']=='domain'){
            return $slug=='home' ? $base.'/' : $base.'/'.$slug;
        }

        if($site['mode']=='prefix'){
            return $slug=='home' ? $base.'/'.$site['url_prefix'] : $base.'/'.$site['url_prefix'].'/'.$slug;
        }

        return $base.'/';
    }

    public static function asset($path='')
    {
        return self::base().'/assets/'.$path;
    }
}
