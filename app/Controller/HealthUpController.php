<?php

declare(strict_types=1);

namespace App\Controller;

use Hyperf\View\RenderInterface;

class HealthUpController extends AbstractController
{
    // public function __construct(
    //     protected \Hyperf\Cache\Cache $cache
    // ) {
    // }

    public function __invoke(RenderInterface $render)
    {
        $checks = [];
        $exception = null;

        try {
            // \Hyperf\DbConnection\Db::connection()->select('SELECT 1');
            // $checks['db'] = 'UP';

            // $this->cache->set('health-check', 'up');
            // $checks['cache'] = 'UP';
        } catch (\Throwable $e) {
            $exception = $e->getMessage();
        }

        return $render->render('health-up', compact('checks', 'exception'));
    }
}
