<?php
class BlogController{
    private $site; private $slug;
    public function __construct($site,$slug=null){ $this->site=$site; $this->slug=$slug; }
    public function index(){
        $blogs = BlogModel::getAll($this->site['instance_key']);
        $seo = SeoModel::get($this->site['instance_key'],'blog');
        $settings = SettingModel::getAll($this->site['instance_key']);
        $site = $this->site;
        include VIEW_PATH.'/frontend/blog.php';
    }
    public function single(){
        $blog = BlogModel::getSingle($this->site['instance_key'],$this->slug);
        if(!$blog){ include VIEW_PATH.'/frontend/404.php'; return; }
        $seo = ['meta_title'=>$blog['meta_title'],'meta_description'=>$blog['meta_description']];
        $settings = SettingModel::getAll($this->site['instance_key']);
        $site = $this->site;
        include VIEW_PATH.'/frontend/blog-details.php';
    }
}
