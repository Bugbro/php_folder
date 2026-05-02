<?php
class Router{
    private $route;
    public function __construct($route){ $this->route = trim($route,'/'); }
    public function dispatch(){
        $tenantResolver = new TenantResolver($this->route);
        $site = $tenantResolver->resolve();
        $segments = array_values(array_filter(explode('/',$this->route)));

        if($site['mode']=='root'){
            $controller = new FrontController($site, 'selector-home');
            $controller->render(); return;
        }

        if($site['mode']=='domain'){
            if(($segments[0] ?? '') == 'blog' && isset($segments[1])){
                (new BlogController($site, $segments[1]))->single(); return;
            }
            $page = $segments[0] ?? 'home';
        } else {
            if(($segments[1] ?? '') == 'blog' && isset($segments[2])){
                (new BlogController($site, $segments[2]))->single(); return;
            }
            $page = $segments[1] ?? 'home';
        }

        if($page == 'blog'){
            (new BlogController($site))->index();
        } else {
            (new FrontController($site, $page))->render();
        }
    }
}
