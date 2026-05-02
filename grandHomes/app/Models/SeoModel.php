<?php
class SeoModel{
    public static function get($instanceKey,$pageSlug){
        $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM seo_pages WHERE instance_key=? AND page_slug=? LIMIT 1");
        $stmt->execute([$instanceKey,$pageSlug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
