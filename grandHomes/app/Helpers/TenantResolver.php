<?php
class TenantResolver
{
    private $route;
    public function __construct($route)
    {
        $this->route = $route;
    }
    public function resolve()
    {
        $pdo = $GLOBALS['pdo'];
        $host = $_SERVER['HTTP_HOST'];
        $segments = array_values(array_filter(explode('/', trim($this->route, '/'))));

        $stmt = $pdo->prepare("SELECT * FROM site_instances WHERE mode='domain' AND domain_name=? AND status=1 LIMIT 1");
        $stmt->execute([$host]);
        $domainSite = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($domainSite) return $domainSite;

        if (isset($segments[0])) {
            $stmt = $pdo->prepare("SELECT * FROM site_instances WHERE mode='prefix' AND url_prefix=? AND status=1 LIMIT 1");
            $stmt->execute([$segments[0]]);
            $prefixSite = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($prefixSite) return $prefixSite;
        }

        return ['instance_key' => null, 'instance_name' => 'Main Selector', 'mode' => 'root', 'theme' => 'default', 'url_prefix' => ''];
    }
}
