<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use DoramaTracker\Core\Config;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    private Config $config;

    protected function setUp(): void
    {
        $reflection = new \ReflectionClass(Config::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $this->config = Config::getInstance();
    }

    public function testSingletonReturnsSameInstance(): void
    {
        $config1 = Config::getInstance();
        $config2 = Config::getInstance();
        $this->assertSame($config1, $config2);
    }

    /**
     * @dataProvider configDataProvider
     */
    public function testGetWithNestedKeys(array $configData, string $key, $expected, $default = null): void
    {
        $reflection = new \ReflectionClass($this->config);
        $property = $reflection->getProperty('config');
        $property->setValue($this->config, $configData);

        if ($default !== null) {
            $this->assertEquals($expected, $this->config->get($key, $default));
        } else {
            $this->assertEquals($expected, $this->config->get($key));
        }
    }

    public static function configDataProvider(): array
    {
        return [
            'simple key' => [
                ['app' => ['name' => 'TestApp']],
                'app.name',
                'TestApp'
            ],
            'nested key' => [
                ['database' => ['connection' => 'sqlite', 'path' => ':memory:']],
                'database.connection',
                'sqlite'
            ],
            'non-existent key returns null' => [
                [],
                'non.existent',
                null
            ],
            'non-existent key returns default' => [
                [],
                'non.existent',
                'default_value',
                'default_value'
            ],
            'deep nested key' => [
                ['level1' => ['level2' => ['level3' => 'value']]],
                'level1.level2.level3',
                'value'
            ]
        ];
    }

    public function testHasMethod(): void
    {
        $testConfig = ['key' => 'value'];

        $reflection = new \ReflectionClass($this->config);
        $property = $reflection->getProperty('config');
        $property->setValue($this->config, $testConfig);

        $this->assertTrue($this->config->has('key'));
        $this->assertFalse($this->config->has('non.existent'));
    }

    public function testLoadMethodWithValidFile(): void
    {
        $testConfigPath = __DIR__ . '/test_config.php';
        file_put_contents($testConfigPath, '<?php return ["test" => "value"];');

        $this->config->load($testConfigPath);
        $this->assertEquals('value', $this->config->get('test'));

        unlink($testConfigPath);
    }

    public function testLoadMethodWithInvalidFile(): void
    {
        $this->expectException(\DoramaTracker\Core\Exceptions\AppException::class);
        $this->config->load('/non/existent/path.php');
    }
}