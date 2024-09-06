<?php

namespace Concept24\Modules\Tests;

use Module;

class FacadeTest extends BaseTestCase
{
    /** @test */
    public function it_can_work_with_container()
    {
        $this->assertInstanceOf(\Concept24\Modules\RepositoryManager::class, $this->app['modules']);
    }

    /** @test */
    public function it_can_work_with_facade()
    {
        $this->assertSame('App\Nova\concept24\modules\src\Facades\Module', (new \ReflectionClass(Module::class))->getName());
    }
}
