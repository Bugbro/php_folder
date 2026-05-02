<?php
class PageModel
{
    public static function getContent($instanceKey, $pageSlug)
    {
        $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM page_content WHERE instance_key=? AND page_slug=?");
        $stmt->execute([$instanceKey, $pageSlug]);
        $data = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[$row['section_key']] = $row;
        }
        return $data;
    }
}
