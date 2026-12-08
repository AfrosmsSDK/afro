<?php

declare(strict_types=1);

namespace AfroMessage\Tests;

use AfroMessage\AfroMessage;
use AfroMessage\Providers\Laminas\ConfigProvider;
use AfroMessage\Providers\Laravel\AfroMessageFacade;
use AfroMessage\Providers\Laravel\AfroMessageServiceProvider;
use AfroMessage\Providers\Slim\Definitions;
use AfroMessage\Providers\Symfony\AfroMessageBundle;
use DI\ContainerBuilder as PhpDiBuilder;
use GuzzleHttp\Psr7\HttpFactory;
use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Laminas\ServiceManager\ServiceManager;
use PHPUnit\Framework\TestCase;
use Slim\Factory\AppFactory;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class ProvidersTest extends TestCase
{
    private array $environment;

    protected function setUp(): void
    {
        $this->environment = $_ENV;
        $_ENV['AFROMESSAGE_API_KEY'] = 'provider-test-key';
    }

    protected function tearDown(): void
    {
        $_ENV = $this->environment;
    }

    public function testLaravelPublishesConfigurationAndResolvesFacadeFromContainer(): void
    {
        if (!class_exists(Application::class)) {
            self::markTestSkipped('Laravel is optional.');
        }

        $app = new Application(dirname(__DIR__));
        $app->instance('config', new Repository(['afromessage' => ['api_key' => 'laravel-test-key']]));
        $app->register(AfroMessageServiceProvider::class);
        $app->boot();
        AfroMessageFacade::setFacadeApplication($app);

        try {
            $sdk = $app->make(AfroMessage::class);
            self::assertSame($sdk, $app->make('afromessage'));
            self::assertSame($sdk, AfroMessageFacade::getFacadeRoot());
            self::assertArrayHasKey(
                dirname(__DIR__) . '/config/afromessage.php',
                AfroMessageServiceProvider::pathsToPublish(AfroMessageServiceProvider::class, 'afromessage-config'),
            );
        } finally {
            AfroMessageFacade::clearResolvedInstances();
            AfroMessageFacade::setFacadeApplication(null);
            $app->flush();
        }
    }

    public function testSymfonyBundleRegistersAnInjectableService(): void
    {
        if (!class_exists(AbstractBundle::class) || !class_exists(ContainerBuilder::class)) {
            self::markTestSkipped('Symfony HttpKernel is optional.');
        }

        $bundle = new AfroMessageBundle();
        $extension = $bundle->getContainerExtension();
        $builder = new ContainerBuilder();
        $builder->registerExtension($extension);
        $builder->loadFromExtension($extension->getAlias());
        $builder->setAlias('test.afromessage', AfroMessage::class)->setPublic(true);
        $builder->compile();

        self::assertInstanceOf(AfroMessage::class, $builder->get('test.afromessage'));
    }

    public function testLaminasServiceManagerResolvesTheProvider(): void
    {
        if (!class_exists(ServiceManager::class)) {
            self::markTestSkipped('Laminas ServiceManager is optional.');
        }

        $config = (new ConfigProvider())();
        $container = new ServiceManager($config['dependencies']);

        self::assertInstanceOf(AfroMessage::class, $container->get(AfroMessage::class));
        self::assertSame($container->get(AfroMessage::class), $container->get(AfroMessage::class));
    }

    public function testSlimDefinitionsResolveInPhpDi(): void
    {
        if (!class_exists(AppFactory::class) || !class_exists(PhpDiBuilder::class)) {
            self::markTestSkipped('Slim uses an optional PHP-DI container.');
        }

        $builder = new PhpDiBuilder();
        $builder->addDefinitions(Definitions::get());
        $app = AppFactory::create(new HttpFactory(), $builder->build());

        self::assertInstanceOf(AfroMessage::class, $app->getContainer()->get(AfroMessage::class));
    }
}
