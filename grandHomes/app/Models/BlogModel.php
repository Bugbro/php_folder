<?php
class BlogModel{
    public static function getAll($instanceKey){
        $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM blogs WHERE instance_key=? ORDER BY id DESC");
        $stmt->execute([$instanceKey]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getSingle($instanceKey,$slug){
        $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM blogs WHERE instance_key=? AND blog_slug=? LIMIT 1");
        $stmt->execute([$instanceKey,$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
