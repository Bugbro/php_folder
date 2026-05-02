<?php
class SettingModel{
    public static function getAll($instanceKey){
        $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM global_settings WHERE instance_key=?");
        $stmt->execute([$instanceKey]);
        $settings = [];
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){ $settings[$row['setting_key']] = $row['setting_value']; }
        return $settings;
    }
}
