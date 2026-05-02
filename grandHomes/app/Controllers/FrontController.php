<?php
class FrontController
{
    private $site;
    private $page;
    public function __construct($site, $page)
    {
        $this->site = $site;
        $this->page = $page;
    }
    public function render()
    {
        $data = [
            'site' => $this->site,
            'content' => $this->site['instance_key'] ? PageModel::getContent($this->site['instance_key'], $this->page) : [],
            'seo' => $this->site['instance_key'] ? SeoModel::get($this->site['instance_key'], $this->page) : [],
            'settings' => $this->site['instance_key'] ? SettingModel::getAll($this->site['instance_key']) : []
        ];
        $view = VIEW_PATH . '/frontend/' . $this->page . '.php';
        if (!file_exists($view)) $view = VIEW_PATH . '/frontend/404.php';
        extract($data);
        include $view;
    }
}
